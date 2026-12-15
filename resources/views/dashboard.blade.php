<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ship CMMS — {{ $vesselName }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f6f9; color: #1f2937; }
        .bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; background: #fff; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; border: 1px solid #e5e7eb; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .card { background: #fff; padding: 14px; border-radius: 8px; border: 1px solid #e5e7eb; }
        .card h3 { margin: 0 0 6px; font-size: 13px; color: #6b7280; }
        .card .num { font-size: 24px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 18px; border: 1px solid #e5e7eb; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 13px; }
        th { background: #f9fafb; }
        .ok { background: #dcfce7; color: #166534; padding: 2px 6px; border-radius: 4px; font-weight: bold; }
        .alert { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 12px; }
        .notice { background: #dbeafe; color: #1e40af; padding: 10px 14px; border-radius: 6px; margin-bottom: 12px; }
        input, select, button { padding: 5px 8px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="bar">
        <div>
            <strong>{{ $vesselName }}</strong> — Ship CMMS (Date: {{ $today }} Asia/Kuala_Lumpur)<br>
            <small>Active User: <strong>{{ $actor['name'] }}</strong> ({{ $actor['role'] }})</small>
        </div>
        <form method="POST" action="{{ route('cmms.role') }}">
            @csrf
            <label>Role:</label>
            <select name="role">
                @foreach (['Chief Engineer', 'Technician', 'Viewer'] as $r)
                    <option value="{{ $r }}" @selected($actor['role'] === $r)>{{ $r }}</option>
                @endforeach
            </select>
            <button type="submit">Switch Role</button>
        </form>
    </div>

    @if(session('status')) <div class="notice">{{ session('status') }}</div> @endif
    @if(session('error')) <div class="alert">{{ session('error') }}</div> @endif

    <div class="grid">
        <div class="card"><h3>Assets</h3><div class="num">{{ $assets->count() }}</div></div>
        <div class="card"><h3>Maintenance Plans</h3><div class="num">{{ $plans->count() }}</div></div>
        <div class="card"><h3>Work Orders</h3><div class="num">{{ $workOrders->count() }}</div></div>
        <div class="card"><h3>Spare Items</h3><div class="num">{{ $spares->count() }}</div></div>
    </div>

    <h2>Maintenance Plans (Calendar / Running-Hour / Dual OR)</h2>
    <table>
        <thead>
            <tr><th>Code</th><th>Asset</th><th>Title</th><th>Trigger</th><th>Interval / Due</th><th>Status</th><th>Create WO</th></tr>
        </thead>
        <tbody>
        @foreach($plans as $p)
            <tr>
                <td>{{ $p->plan_code }}</td>
                <td>{{ $p->asset_code }}</td>
                <td>{{ $p->title }}</td>
                <td>{{ $p->trigger_type }}</td>
                <td>
                    Days: {{ $p->interval_days }} (Due: {{ $p->next_due_date }})
                    @if($p->interval_hours) | Hrs: {{ $p->interval_hours }} (Target: {{ $p->hours_target }}, Cur: {{ $p->current_hours ?? '-' }}) @endif
                </td>
                <td><span class="{{ $p->is_due ? 'ok' : '' }}">{{ $p->due_label }}</span></td>
                <td>
                    <form method="POST" action="{{ route('cmms.wo.create') }}" style="display:inline;">
                        @csrf
                        <input type="hidden" name="maintenance_plan_id" value="{{ $p->id }}">
                        <select name="priority"><option>Medium</option><option>High</option><option>Low</option></select>
                        <button type="submit">+ WO</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>Work Orders</h2>
    <table>
        <thead>
            <tr><th>WO #</th><th>Asset</th><th>Plan</th><th>Title</th><th>Status</th><th>Return / Notes</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @foreach($workOrders as $wo)
            <tr>
                <td>{{ $wo->wo_number }}</td>
                <td>{{ $wo->asset_code }}</td>
                <td>{{ $wo->plan_code }}</td>
                <td>{{ $wo->title }}</td>
                <td><strong>{{ $wo->status }}</strong></td>
                <td>{{ $wo->return_reason ?? $wo->completion_notes ?? '-' }}</td>
                <td>
                    @if($wo->status !== 'Closed')
                        <form method="POST" action="{{ route('cmms.wo.transition', $wo->id) }}" style="display:inline-flex; gap:4px; flex-wrap:wrap;">
                            @csrf
                            <select name="action">
                                <option value="start">Start (In progress)</option>
                                <option value="submit">Submit</option>
                                <option value="return">Return (Chief Eng)</option>
                                <option value="close">Close (Chief Eng)</option>
                            </select>
                            <input type="text" name="return_reason" placeholder="Return reason (if return)">
                            <input type="number" step="0.1" name="actual_completed_hours" placeholder="Actual hrs">
                            <button type="submit">Apply</button>
                        </form>
                    @else
                        <span>Archived ({{ $wo->approved_by ?? 'Closed' }})</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>Spare Parts & Stock Issue</h2>
    <table>
        <thead>
            <tr><th>Code</th><th>Part Name</th><th>Stock</th><th>Min</th><th>Issue Stock</th></tr>
        </thead>
        <tbody>
        @foreach($spares as $sp)
            <tr>
                <td>{{ $sp->part_code }}</td>
                <td>{{ $sp->name }}</td>
                <td><strong>{{ $sp->quantity_in_stock }}</strong> {{ $sp->unit }}</td>
                <td>{{ $sp->minimum_stock }} {{ $sp->unit }}</td>
                <td>
                    <form method="POST" action="{{ route('cmms.spare.issue') }}" style="display:inline-flex; gap:4px;">
                        @csrf
                        <input type="hidden" name="spare_item_id" value="{{ $sp->id }}">
                        <input type="number" name="quantity" min="1" value="1" style="width:60px;">
                        <button type="submit">Issue</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <h2>Recent Audit Trail</h2>
    <table>
        <thead><tr><th>Time</th><th>Actor</th><th>Role</th><th>Action</th><th>Target</th><th>Details</th></tr></thead>
        <tbody>
        @foreach($audits as $a)
            <tr>
                <td>{{ $a->created_at }}</td>
                <td>{{ $a->actor_name }}</td>
                <td>{{ $a->actor_role }}</td>
                <td>{{ $a->action }}</td>
                <td>{{ $a->target_code }}</td>
                <td>{{ $a->details }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
