<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CmmsController extends Controller
{
        private function currentActor(Request $request): array
    {
        $user = $request->user();
        $baseRole = $user?->role ?? "Viewer";
        $sessionRole = $request->session()->get('cmms_role');
        $allowedRoles = ["Chief Engineer", "Technician", "Viewer"];

        $role = ($baseRole === 'Chief Engineer' && in_array($sessionRole, $allowedRoles, true))
            ? $sessionRole
            : $baseRole;

        return [
            "name" => $user?->name ?? "Viewer Amir",
            "role" => in_array($role, $allowedRoles, true) ? $role : "Viewer",
        ];
    }

    private function authorizeRole(array $actor, array $allowed): void
    {
        abort_unless(in_array($actor['role'], $allowed, true), 403, 'Unauthorized action for role: ' . $actor['role']);
    }

    public function switchRole(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:Chief Engineer,Technician,Viewer',
        ]);
        $request->session()->put('cmms_role', $data['role']);

        return redirect('/')->with('status', 'Active role switched to ' . $data['role']);
    }

    public function index(Request $request)
    {
        $actor = $this->currentActor($request);
        $today = Carbon::now('Asia/Kuala_Lumpur')->toDateString();

        $assets = DB::table('assets')->orderBy('asset_code')->get()->keyBy('id');
        $plans = DB::table('maintenance_plans')->orderBy('plan_code')->get()->map(function ($plan) use ($assets, $today) {
            $asset = $assets->get($plan->asset_id);
            $calDue = $plan->next_due_date ? ($today >= $plan->next_due_date) : false;

            $hoursDue = false;
            $hoursTarget = null;
            if ($plan->interval_hours !== null && $plan->last_completed_hours !== null) {
                $hoursTarget = (float) $plan->last_completed_hours + (float) $plan->interval_hours;
                if ($asset && $asset->current_hours !== null) {
                    $hoursDue = ((float) $asset->current_hours >= $hoursTarget);
                }
            }

            $isDue = match ($plan->trigger_type) {
                'calendar' => $calDue,
                'running_hour' => $hoursDue,
                'dual' => ($calDue || $hoursDue),
                default => $calDue,
            };

            $plan->asset_code = $asset->asset_code ?? '-';
            $plan->current_hours = $asset->current_hours ?? null;
            $plan->hours_target = $hoursTarget;
            $plan->due_label = $isDue ? 'Due / Action Needed' : 'Scheduled';
            $plan->is_due = $isDue;

            return $plan;
        });

        $workOrders = DB::table('work_orders')->orderByDesc('id')->get()->map(function ($wo) use ($assets, $plans) {
            $plan = $plans->firstWhere('id', $wo->maintenance_plan_id);
            $wo->asset_code = $assets->get($wo->asset_id)->asset_code ?? '-';
            $wo->plan_code = $plan->plan_code ?? '-';
            return $wo;
        });

        $spares = DB::table('spare_items')->orderBy('part_code')->get();
        $movements = DB::table('spare_movements')->orderByDesc('id')->limit(10)->get();
        $audits = DB::table('audit_logs')->orderByDesc('id')->limit(10)->get();

        return view('dashboard', [
            'actor' => $actor,
            'today' => $today,
            'vesselName' => 'Training Vessel Seri Ilmu',
            'assets' => $assets->values(),
            'plans' => $plans,
            'workOrders' => $workOrders,
            'spares' => $spares,
            'movements' => $movements,
            'audits' => $audits,
        ]);
    }

    public function createWorkOrder(Request $request)
    {
        $actor = $this->currentActor($request);
        $this->authorizeRole($actor, ['Chief Engineer', 'Technician']);

        $data = $request->validate([
            'maintenance_plan_id' => 'required|integer|exists:maintenance_plans,id',
            'priority' => 'required|in:Low,Medium,High',
            'assigned_to' => 'nullable|string|max:100',
        ]);

        return DB::transaction(function () use ($data, $actor) {
            $plan = DB::table('maintenance_plans')->where('id', $data['maintenance_plan_id'])->lockForUpdate()->first();

            $existingActive = DB::table('work_orders')
                ->where('maintenance_plan_id', $plan->id)
                ->whereIn('status', ['Open', 'In progress', 'Submitted'])
                ->exists();

            if ($existingActive) {
                return redirect('/')->with('error', "Active work order already exists for plan {$plan->plan_code}.");
            }

            $woNumber = 'WO-' . date('YmdHis') . '-' . rand(10, 99);
            DB::table('work_orders')->insert([
                'wo_number' => $woNumber,
                'asset_id' => $plan->asset_id,
                'maintenance_plan_id' => $plan->id,
                'title' => $plan->title,
                'priority' => $data['priority'],
                'status' => 'Open',
                'assigned_to' => $data['assigned_to'] ?: 'Tech. Danish',
                'scheduled_date' => Carbon::now('Asia/Kuala_Lumpur')->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('audit_logs')->insert([
                'actor_name' => $actor['name'],
                'actor_role' => $actor['role'],
                'action' => 'CREATE_WORK_ORDER',
                'target_type' => 'WorkOrder',
                'target_code' => $woNumber,
                'details' => "Created from plan {$plan->plan_code}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect('/')->with('status', "Created {$woNumber} for {$plan->plan_code}.");
        });
    }

    public function transitionWorkOrder(Request $request, int $id)
    {
        $actor = $this->currentActor($request);
        $data = $request->validate([
            'action' => 'required|in:start,submit,return,close',
            'return_reason' => 'nullable|string|max:500',
            'completion_notes' => 'nullable|string|max:500',
            'actual_completed_date' => 'nullable|date',
            'actual_completed_hours' => 'nullable|numeric|min:0',
        ]);

        if ($data['action'] === 'return' && empty(trim((string) ($data['return_reason'] ?? '')))) {
            return redirect('/')->with('error', 'Return reason is required when returning a submitted work order.');
        }

        return DB::transaction(function () use ($id, $data, $actor) {
            $wo = DB::table('work_orders')->where('id', $id)->lockForUpdate()->first();
            abort_unless($wo, 404);

            if ($data['action'] === 'start') {
                $this->authorizeRole($actor, ['Chief Engineer', 'Technician']);
                if ($wo->status !== 'Open') {
                    return redirect('/')->with('error', 'Only Open work orders can move to In progress.');
                }
                DB::table('work_orders')->where('id', $id)->update([
                    'status' => 'In progress',
                    'updated_at' => now(),
                ]);
            } elseif ($data['action'] === 'submit') {
                $this->authorizeRole($actor, ['Chief Engineer', 'Technician']);
                if ($wo->status !== 'In progress') {
                    return redirect('/')->with('error', 'Only In progress work orders can be submitted.');
                }
                $completedDate = $data['actual_completed_date'] ?? Carbon::now('Asia/Kuala_Lumpur')->toDateString();
                $completionNotes = trim((string) ($data['completion_notes'] ?? ''));
                DB::table('work_orders')->where('id', $id)->update([
                    'status' => 'Submitted',
                    'completion_notes' => $completionNotes !== '' ? $completionNotes : 'Completed task and recorded evidence.',
                    'actual_completed_date' => $completedDate,
                    'actual_completed_hours' => $data['actual_completed_hours'] ?? null,
                    'updated_at' => now(),
                ]);
            } elseif ($data['action'] === 'return') {
                $this->authorizeRole($actor, ['Chief Engineer']);
                if ($wo->status !== 'Submitted') {
                    return redirect('/')->with('error', 'Only Submitted work orders can be returned.');
                }
                DB::table('work_orders')->where('id', $id)->update([
                    'status' => 'In progress',
                    'return_reason' => $data['return_reason'],
                    'updated_at' => now(),
                ]);
            } elseif ($data['action'] === 'close') {
                $this->authorizeRole($actor, ['Chief Engineer']);
                if ($wo->status !== 'Submitted') {
                    return redirect('/')->with('error', 'Only Submitted work orders can be closed.');
                }
                $compDate = $wo->actual_completed_date ?: Carbon::now('Asia/Kuala_Lumpur')->toDateString();
                DB::table('work_orders')->where('id', $id)->update([
                    'status' => 'Closed',
                    'approved_by' => $actor['name'],
                    'approved_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($wo->maintenance_plan_id) {
                    $plan = DB::table('maintenance_plans')->where('id', $wo->maintenance_plan_id)->first();
                    if ($plan) {
                        $nextDue = Carbon::parse($compDate)->addDays((int) $plan->interval_days)->toDateString();
                        DB::table('maintenance_plans')->where('id', $plan->id)->update([
                            'last_completed_date' => $compDate,
                            'last_completed_hours' => $wo->actual_completed_hours ?? $plan->last_completed_hours,
                            'next_due_date' => $nextDue,
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::table('audit_logs')->insert([
                'actor_name' => $actor['name'],
                'actor_role' => $actor['role'],
                'action' => 'WO_' . strtoupper($data['action']),
                'target_type' => 'WorkOrder',
                'target_code' => $wo->wo_number,
                'details' => $data['return_reason'] ?? $data['completion_notes'] ?? 'State updated',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect('/')->with('status', "{$wo->wo_number} action '{$data['action']}' completed.");
        });
    }

    public function issueSpare(Request $request)
    {
        $actor = $this->currentActor($request);
        $this->authorizeRole($actor, ['Chief Engineer', 'Technician']);

        $data = $request->validate([
            'spare_item_id' => 'required|integer|exists:spare_items,id',
            'quantity' => 'required|integer|min:1',
            'work_order_id' => 'nullable|integer|exists:work_orders,id',
        ]);

        return DB::transaction(function () use ($data, $actor) {
            $spare = DB::table('spare_items')->where('id', $data['spare_item_id'])->lockForUpdate()->first();
            if ((int) $spare->quantity_in_stock < (int) $data['quantity']) {
                return redirect('/')->with('error', "Insufficient stock for {$spare->part_code} (Available: {$spare->quantity_in_stock} {$spare->unit}).");
            }

            $newQty = (int) $spare->quantity_in_stock - (int) $data['quantity'];
            DB::table('spare_items')->where('id', $spare->id)->update([
                'quantity_in_stock' => $newQty,
                'updated_at' => now(),
            ]);

            DB::table('spare_movements')->insert([
                'spare_item_id' => $spare->id,
                'work_order_id' => $data['work_order_id'] ?? null,
                'quantity_delta' => -((int) $data['quantity']),
                'actor_name' => $actor['name'],
                'actor_role' => $actor['role'],
                'reason' => 'Issued for maintenance work',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('audit_logs')->insert([
                'actor_name' => $actor['name'],
                'actor_role' => $actor['role'],
                'action' => 'ISSUE_SPARE',
                'target_type' => 'SpareItem',
                'target_code' => $spare->part_code,
                'details' => "Issued {$data['quantity']} {$spare->unit}; remaining {$newQty}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect('/')->with('status', "Issued {$data['quantity']} {$spare->unit} of {$spare->part_code}.");
        });
    }
}
