<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('Viewer')->after('password');
            }
        });

        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'vessel_name')) {
                $table->string('vessel_name')->default('Training Vessel Seri Ilmu')->after('id');
            }
            if (!Schema::hasColumn('assets', 'subsystem')) {
                $table->string('subsystem')->nullable()->after('category');
            }
            if (!Schema::hasColumn('assets', 'criticality')) {
                $table->string('criticality')->default('Medium')->after('location');
            }
            if (!Schema::hasColumn('assets', 'has_hour_meter')) {
                $table->boolean('has_hour_meter')->default(false)->after('status');
            }
            if (!Schema::hasColumn('assets', 'current_hours')) {
                $table->decimal('current_hours', 10, 1)->nullable()->after('has_hour_meter');
            }
        });

        Schema::table('maintenance_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_plans', 'trigger_type')) {
                $table->string('trigger_type')->default('calendar')->after('title');
            }
            if (!Schema::hasColumn('maintenance_plans', 'interval_hours')) {
                $table->decimal('interval_hours', 10, 1)->nullable()->after('interval_days');
            }
            if (!Schema::hasColumn('maintenance_plans', 'last_completed_date')) {
                $table->date('last_completed_date')->nullable()->after('next_due_date');
            }
            if (!Schema::hasColumn('maintenance_plans', 'last_completed_hours')) {
                $table->decimal('last_completed_hours', 10, 1)->nullable()->after('last_completed_date');
            }
            if (!Schema::hasColumn('maintenance_plans', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('last_completed_hours');
            }
        });

        Schema::table('work_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('work_orders', 'assigned_to')) {
                $table->string('assigned_to')->nullable()->after('status');
            }
            if (!Schema::hasColumn('work_orders', 'return_reason')) {
                $table->text('return_reason')->nullable()->after('assigned_to');
            }
            if (!Schema::hasColumn('work_orders', 'completion_notes')) {
                $table->text('completion_notes')->nullable()->after('return_reason');
            }
            if (!Schema::hasColumn('work_orders', 'actual_completed_date')) {
                $table->date('actual_completed_date')->nullable()->after('scheduled_date');
            }
            if (!Schema::hasColumn('work_orders', 'actual_completed_hours')) {
                $table->decimal('actual_completed_hours', 10, 1)->nullable()->after('actual_completed_date');
            }
            if (!Schema::hasColumn('work_orders', 'approved_by')) {
                $table->string('approved_by')->nullable()->after('actual_completed_hours');
            }
            if (!Schema::hasColumn('work_orders', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
        });

        Schema::create('spare_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_item_id')->constrained('spare_items')->cascadeOnDelete();
            $table->foreignId('work_order_id')->nullable()->constrained('work_orders')->nullOnDelete();
            $table->integer('quantity_delta');
            $table->string('actor_name');
            $table->string('actor_role');
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('actor_name');
            $table->string('actor_role');
            $table->string('action');
            $table->string('target_type');
            $table->string('target_code');
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('spare_movements');
    }
};
