<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\MaintenancePlan;
use App\Models\SpareItem;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VesselCmmsSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Chief Eng. Harith', 'email' => 'chief@seriilmu.local', 'role' => 'Chief Engineer'],
            ['name' => 'Tech. Danish', 'email' => 'tech@seriilmu.local', 'role' => 'Technician'],
            ['name' => 'Viewer Amir', 'email' => 'viewer@seriilmu.local', 'role' => 'Viewer'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('DemoPass123!'),
                    'role' => $u['role'],
                ]
            );
        }

        $assetsData = [
            ['asset_code' => 'AST-001', 'name' => 'Port Main Engine', 'category' => 'Propulsion', 'subsystem' => 'Propulsion', 'location' => 'Main Engine Room', 'criticality' => 'Critical', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 1450.0],
            ['asset_code' => 'AST-002', 'name' => 'Starboard Main Engine', 'category' => 'Propulsion', 'subsystem' => 'Propulsion', 'location' => 'Main Engine Room', 'criticality' => 'Critical', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 1420.0],
            ['asset_code' => 'AST-003', 'name' => 'Port Gearbox', 'category' => 'Transmission', 'subsystem' => 'Transmission', 'location' => 'Gearbox Compartment', 'criticality' => 'High', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 1450.0],
            ['asset_code' => 'AST-004', 'name' => 'Starboard Gearbox', 'category' => 'Transmission', 'subsystem' => 'Transmission', 'location' => 'Gearbox Compartment', 'criticality' => 'High', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 1420.0],
            ['asset_code' => 'AST-005', 'name' => 'Generator Set No. 1', 'category' => 'Electrical Power', 'subsystem' => 'Electrical', 'location' => 'Auxiliary Engine Room', 'criticality' => 'Critical', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 2180.0],
            ['asset_code' => 'AST-006', 'name' => 'Bilge Pump', 'category' => 'Bilge System', 'subsystem' => 'Bilge', 'location' => 'Engine Room Lower Deck', 'criticality' => 'High', 'status' => 'Operational', 'has_hour_meter' => false, 'current_hours' => null],
            ['asset_code' => 'AST-007', 'name' => 'Fire Pump', 'category' => 'Fire Main', 'subsystem' => 'Fire Safety', 'location' => 'Engine Room Lower Deck', 'criticality' => 'Critical', 'status' => 'Operational', 'has_hour_meter' => false, 'current_hours' => null],
            ['asset_code' => 'AST-008', 'name' => 'Steering Hydraulic Unit', 'category' => 'Steering', 'subsystem' => 'Steering', 'location' => 'Steering Gear Flat', 'criticality' => 'Critical', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 980.0],
            ['asset_code' => 'AST-009', 'name' => 'Sea-Water Cooling Pump', 'category' => 'Cooling', 'subsystem' => 'Cooling', 'location' => 'Engine Room Starboard', 'criticality' => 'High', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 1890.0],
            ['asset_code' => 'AST-010', 'name' => 'Air Compressor', 'category' => 'Compressed Air', 'subsystem' => 'Pneumatics', 'location' => 'Engine Room Port Side', 'criticality' => 'Medium', 'status' => 'Operational', 'has_hour_meter' => true, 'current_hours' => 640.0],
        ];

        $assets = [];
        foreach ($assetsData as $item) {
            $item['vessel_name'] = 'Training Vessel Seri Ilmu';
            $assets[$item['asset_code']] = Asset::updateOrCreate(
                ['asset_code' => $item['asset_code']],
                $item
            );
        }

        $plansData = [
            ['plan_code' => 'MP-001', 'asset_code' => 'AST-006', 'title' => 'Bilge Pump Valve & Seal Inspection', 'maintenance_type' => 'Calendar', 'trigger_type' => 'calendar', 'interval_days' => 30, 'interval_hours' => null, 'next_due_date' => '2026-12-01', 'last_completed_date' => '2026-11-01', 'last_completed_hours' => null],
            ['plan_code' => 'MP-002', 'asset_code' => 'AST-007', 'title' => 'Fire Main Pressure & Line Test', 'maintenance_type' => 'Calendar', 'trigger_type' => 'calendar', 'interval_days' => 14, 'interval_hours' => null, 'next_due_date' => '2026-12-10', 'last_completed_date' => '2026-11-26', 'last_completed_hours' => null],
            ['plan_code' => 'MP-003', 'asset_code' => 'AST-008', 'title' => 'Steering Hydraulic Oil & Leak Check', 'maintenance_type' => 'Calendar', 'trigger_type' => 'calendar', 'interval_days' => 30, 'interval_hours' => null, 'next_due_date' => '2026-12-25', 'last_completed_date' => '2026-11-25', 'last_completed_hours' => null],

            ['plan_code' => 'MP-004', 'asset_code' => 'AST-005', 'title' => 'Generator Set Lube Oil & Filter Change', 'maintenance_type' => 'Running Hours', 'trigger_type' => 'running_hour', 'interval_days' => 30, 'interval_hours' => 250.0, 'next_due_date' => '2026-12-20', 'last_completed_date' => '2026-11-20', 'last_completed_hours' => 1930.0],
            ['plan_code' => 'MP-005', 'asset_code' => 'AST-009', 'title' => 'Sea-Water Cooling Impeller Service', 'maintenance_type' => 'Running Hours', 'trigger_type' => 'running_hour', 'interval_days' => 30, 'interval_hours' => 300.0, 'next_due_date' => '2026-12-22', 'last_completed_date' => '2026-11-22', 'last_completed_hours' => 1600.0],
            ['plan_code' => 'MP-006', 'asset_code' => 'AST-010', 'title' => 'Air Compressor Unloader & Valve Check', 'maintenance_type' => 'Running Hours', 'trigger_type' => 'running_hour', 'interval_days' => 30, 'interval_hours' => 200.0, 'next_due_date' => '2026-12-28', 'last_completed_date' => '2026-11-28', 'last_completed_hours' => 450.0],

            ['plan_code' => 'MP-007', 'asset_code' => 'AST-001', 'title' => 'Port Main Engine Lube & Filter Service', 'maintenance_type' => 'Dual (Calendar OR Hours)', 'trigger_type' => 'dual', 'interval_days' => 30, 'interval_hours' => 250.0, 'next_due_date' => '2026-12-01', 'last_completed_date' => '2026-11-01', 'last_completed_hours' => 1200.0],
            ['plan_code' => 'MP-008', 'asset_code' => 'AST-002', 'title' => 'Starboard Main Engine Injector & Filter Check', 'maintenance_type' => 'Dual (Calendar OR Hours)', 'trigger_type' => 'dual', 'interval_days' => 30, 'interval_hours' => 250.0, 'next_due_date' => '2026-12-28', 'last_completed_date' => '2026-11-28', 'last_completed_hours' => 1200.0],
        ];

        $plans = [];
        foreach ($plansData as $p) {
            $plans[$p['plan_code']] = MaintenancePlan::updateOrCreate(
                ['plan_code' => $p['plan_code']],
                [
                    'asset_id' => $assets[$p['asset_code']]->id,
                    'title' => $p['title'],
                    'maintenance_type' => $p['maintenance_type'],
                    'trigger_type' => $p['trigger_type'],
                    'interval_days' => $p['interval_days'],
                    'interval_hours' => $p['interval_hours'],
                    'next_due_date' => $p['next_due_date'],
                    'last_completed_date' => $p['last_completed_date'],
                    'last_completed_hours' => $p['last_completed_hours'],
                    'is_active' => true,
                ]
            );
        }

        $workOrdersData = [
            ['wo_number' => 'WO-2026-001', 'asset_code' => 'AST-001', 'plan_code' => 'MP-007', 'title' => 'Port Main Engine Lube & Filter Service', 'priority' => 'High', 'status' => 'In progress', 'assigned_to' => 'Tech. Danish', 'scheduled_date' => '2026-12-05'],
            ['wo_number' => 'WO-2026-002', 'asset_code' => 'AST-005', 'plan_code' => 'MP-004', 'title' => 'Generator Set 1 Lube Oil & Filter Change', 'priority' => 'High', 'status' => 'Open', 'assigned_to' => 'Tech. Danish', 'scheduled_date' => '2026-12-12'],
            ['wo_number' => 'WO-2026-003', 'asset_code' => 'AST-006', 'plan_code' => 'MP-001', 'title' => 'Bilge Pump Valve & Seal Inspection', 'priority' => 'Medium', 'status' => 'Submitted', 'assigned_to' => 'Tech. Danish', 'scheduled_date' => '2026-12-01'],
            ['wo_number' => 'WO-2026-004', 'asset_code' => 'AST-007', 'plan_code' => 'MP-002', 'title' => 'Fire Main Pressure & Line Test', 'priority' => 'High', 'status' => 'Closed', 'assigned_to' => 'Tech. Danish', 'scheduled_date' => '2026-11-26'],
            ['wo_number' => 'WO-2026-005', 'asset_code' => 'AST-009', 'plan_code' => 'MP-005', 'title' => 'Sea-Water Cooling Impeller Service', 'priority' => 'Medium', 'status' => 'Open', 'assigned_to' => 'Tech. Danish', 'scheduled_date' => '2026-12-14'],
            ['wo_number' => 'WO-2026-006', 'asset_code' => 'AST-010', 'plan_code' => 'MP-006', 'title' => 'Air Compressor Unloader & Valve Check', 'priority' => 'Low', 'status' => 'Closed', 'assigned_to' => 'Tech. Danish', 'scheduled_date' => '2026-11-28'],
        ];

        foreach ($workOrdersData as $wo) {
            WorkOrder::updateOrCreate(
                ['wo_number' => $wo['wo_number']],
                [
                    'asset_id' => $assets[$wo['asset_code']]->id,
                    'maintenance_plan_id' => $wo['plan_code'] ? $plans[$wo['plan_code']]->id : null,
                    'title' => $wo['title'],
                    'priority' => $wo['priority'],
                    'status' => $wo['status'],
                    'assigned_to' => $wo['assigned_to'],
                    'scheduled_date' => $wo['scheduled_date'],
                    'actual_completed_date' => $wo['status'] === 'Closed' ? $wo['scheduled_date'] : null,
                    'approved_by' => $wo['status'] === 'Closed' ? 'Chief Eng. Harith' : null,
                    'approved_at' => $wo['status'] === 'Closed' ? now() : null,
                ]
            );
        }

        $sparesData = [
            ['part_code' => 'SPR-001', 'name' => 'Marine Lube Oil Filter Element', 'unit' => 'pcs', 'quantity_in_stock' => 12, 'minimum_stock' => 4, 'asset_code' => 'AST-001'],
            ['part_code' => 'SPR-002', 'name' => 'Fuel Injection High-Pressure Seal Kit', 'unit' => 'set', 'quantity_in_stock' => 6, 'minimum_stock' => 2, 'asset_code' => 'AST-002'],
            ['part_code' => 'SPR-003', 'name' => 'Generator Lube Filter Cartridge', 'unit' => 'pcs', 'quantity_in_stock' => 2, 'minimum_stock' => 2, 'asset_code' => 'AST-005'],
            ['part_code' => 'SPR-004', 'name' => 'ISO VG 46 Hydraulic Oil', 'unit' => 'liter', 'quantity_in_stock' => 80, 'minimum_stock' => 30, 'asset_code' => 'AST-008'],
            ['part_code' => 'SPR-005', 'name' => 'Cooling Pump Neoprene Impeller', 'unit' => 'pcs', 'quantity_in_stock' => 1, 'minimum_stock' => 2, 'asset_code' => 'AST-009'],
            ['part_code' => 'SPR-006', 'name' => 'Air Compressor Intake Filter Cartridge', 'unit' => 'pcs', 'quantity_in_stock' => 5, 'minimum_stock' => 2, 'asset_code' => 'AST-010'],
        ];

        foreach ($sparesData as $spare) {
            SpareItem::updateOrCreate(
                ['part_code' => $spare['part_code']],
                [
                    'part_code' => $spare['part_code'],
                    'name' => $spare['name'],
                    'unit' => $spare['unit'],
                    'quantity_in_stock' => $spare['quantity_in_stock'],
                    'minimum_stock' => $spare['minimum_stock'],
                    'asset_id' => $spare['asset_code'] ? $assets[$spare['asset_code']]->id : null,
                ]
            );
        }
    }
}
