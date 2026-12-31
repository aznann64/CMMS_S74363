<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ship CMMS — {{ config('cmms.vessel_name', 'OSV Apex Endeavour') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ file_exists(public_path('css/theme.css')) ? filemtime(public_path('css/theme.css')) : '1' }}">
    @endif
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @php
        $duePlans = $plans->filter(fn ($p) => $p->is_due)->count();
        $activeOrders = $workOrders->filter(fn ($w) => in_array($w->status, ['Open', 'In progress', 'Submitted'], true))->count();
        $lowSpares = $spares->filter(fn ($s) => (int) $s->quantity_in_stock <= (int) $s->minimum_stock)->count();
    @endphp

    <div class="app-shell">
        <aside class="sidebar" aria-label="Primary navigation">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2.5l8 3.2v5.1c0 4.7-3.1 8.6-8 10.7-4.9-2.1-8-6-8-10.7V5.7l8-3.2Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M7.5 9.5h9M7.5 12.5h9M7.5 15.5h5.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <span class="brand-name">OSV Apex</span>
                    <span class="brand-sub">Endeavour · CMMS</span>
                </span>
            </div>

            <nav class="sidebar-nav">
                <span class="micro-label micro-label--muted">Engineering</span>
                <a href="#overview" class="nav-link is-active">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.2" stroke="currentColor" stroke-width="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.2" stroke="currentColor" stroke-width="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.2" stroke="currentColor" stroke-width="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.2" stroke="currentColor" stroke-width="1.5"/></svg>
                    Overview
                    <span class="nav-index">01</span>
                </a>
                <a href="#plans" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="1.8" stroke="currentColor" stroke-width="1.5"/><path d="M3.5 9.5h17M8 3.5v3M16 3.5v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Maintenance Plans
                    <span class="nav-index">02</span>
                </a>
                <a href="#work-orders" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14.5 6.5a3.5 3.5 0 0 0-4.3 4.3L4 17l3 3 6.2-6.2a3.5 3.5 0 0 0 4.3-4.3l-2.1 2.1-2.4-.6-.6-2.4 2.1-2.1Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                    Work Orders
                    <span class="nav-index">03</span>
                </a>
                <a href="#spares" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5l8 4.2v8.6l-8 4.2-8-4.2V7.7l8-4.2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M4 7.7l8 4.2 8-4.2M12 11.9v8.6" stroke="currentColor" stroke-width="1.5"/></svg>
                    Spare Parts
                    <span class="nav-index">04</span>
                </a>
                <a href="#audit" class="nav-link">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4.5h14v15H5z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M8.5 8.5h7M8.5 12h7M8.5 15.5h4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    Audit Trail
                    <span class="nav-index">05</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <span class="micro-label micro-label--muted">Active Watch</span>
                <div class="actor-name">{{ $actor['name'] }}</div>
                <div class="actor-role">{{ $actor['role'] }}</div>
            </div>
        </aside>

        <div class="main-column">
            <header class="topbar">
                <div class="topbar-title">
                    <span class="eyebrow">Engineering Operations</span>
                    <h1>{{ config('cmms.vessel_name', 'OSV Apex Endeavour') }}</h1>
                    <div class="vessel-line">
                        <span class="vessel-pill">Ship CMMS</span>
                        <span class="mono">{{ $today }}</span>
                        <span>Asia/Kuala_Lumpur</span>
                        <span aria-hidden="true">·</span>
                        <span>Active User: <strong>{{ $actor['name'] }}</strong> ({{ $actor['role'] }})</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('cmms.role') }}" class="role-form">
                    @csrf
                    <label for="role-switch" class="micro-label micro-label--muted">Role</label>
                    <select id="role-switch" name="role" class="field-sm">
                        @foreach (['Chief Engineer', 'Technician', 'Viewer'] as $r)
                            <option value="{{ $r }}" @selected($actor['role'] === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm">Switch Role</button>
                </form>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                </form>
            </header>

            <main class="content" id="main-content" tabindex="-1">
                @if(session('status'))
                    <div class="alert alert-success" role="status">
                        <span><strong>Confirmed.</strong> {{ session('status') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        <span><strong>Action failed.</strong> {{ session('error') }}</span>
                    </div>
                @endif

                <section id="overview" class="section" aria-labelledby="overview-heading">
                    <div class="page-intro">
                        <div>
                            <span class="eyebrow">Overview</span>
                            <h2 id="overview-heading" class="sr-only">Asset and maintenance overview</h2>
                            <p>Planned maintenance, active work orders, and stock readiness for OSV Apex Endeavour.</p>
                        </div>
                    </div>

                    <div class="kpi-grid">
                        <div class="kpi-card">
                            <span class="kpi-label">Assets</span>
                            <span class="kpi-value">{{ $assets->count() }}</span>
                            <span class="kpi-meta">Registered vessel assets</span>
                        </div>
                        <div class="kpi-card">
                            <span class="kpi-label">Maintenance Plans</span>
                            <span class="kpi-value">{{ $plans->count() }}</span>
                            <span class="kpi-meta {{ $duePlans > 0 ? 'is-danger' : 'is-ok' }}">
                                <strong>{{ $duePlans }}</strong> due / action needed
                            </span>
                        </div>
                        <div class="kpi-card">
                            <span class="kpi-label">Work Orders</span>
                            <span class="kpi-value">{{ $workOrders->count() }}</span>
                            <span class="kpi-meta {{ $activeOrders > 0 ? 'is-warn' : 'is-ok' }}">
                                <strong>{{ $activeOrders }}</strong> active
                            </span>
                        </div>
                        <div class="kpi-card">
                            <span class="kpi-label">Spare Items</span>
                            <span class="kpi-value">{{ $spares->count() }}</span>
                            <span class="kpi-meta {{ $lowSpares > 0 ? 'is-warn' : 'is-ok' }}">
                                <strong>{{ $lowSpares }}</strong> at or below minimum
                            </span>
                        </div>
                    </div>
                </section>

                <section id="plans" class="section" aria-labelledby="plans-heading">
                    <div class="section-head">
                        <div>
                            <span class="eyebrow">Planned Maintenance</span>
                            <h2 id="plans-heading">Maintenance Plans (Calendar / Running-Hour / Dual OR)</h2>
                        </div>
                        <span class="section-meta mono">{{ $plans->count() }} plans</span>
                    </div>

                    <div class="panel">
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Asset</th>
                                        <th>Title</th>
                                        <th>Trigger</th>
                                        <th>Interval / Due</th>
                                        <th>Status</th>
                                        <th class="col-action-sm">Create WO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($plans as $p)
                                    <tr>
                                        <td class="cell-code">{{ $p->plan_code }}</td>
                                        <td class="cell-code">{{ $p->asset_code }}</td>
                                        <td class="cell-strong">{{ $p->title }}</td>
                                        <td>
                                            <span class="pill pill-neutral">{{ $p->trigger_type }}</span>
                                        </td>
                                        <td>
                                            <span class="mono">Days: {{ $p->interval_days }}</span>
                                            <span class="cell-sub">Due: <span class="mono">{{ $p->next_due_date }}</span></span>
                                            @if($p->interval_hours)
                                                <span class="cell-sub">
                                                    <span class="mono">Hrs: {{ $p->interval_hours }}</span>
                                                    (Target: <span class="mono">{{ $p->hours_target }}</span>, Cur: <span class="mono">{{ $p->current_hours ?? '-' }}</span>)
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="pill {{ $p->is_due ? 'pill-danger' : 'pill-ok' }}">{{ $p->due_label }}</span>
                                        </td>
                                        <td class="col-action-sm">
                                            <form method="POST" action="{{ route('cmms.wo.create') }}" class="inline-form">
                                                @csrf
                                                <input type="hidden" name="maintenance_plan_id" value="{{ $p->id }}">
                                                <select name="priority" class="field-sm" aria-label="Work order priority for {{ $p->plan_code }}">
                                                    <option>Medium</option>
                                                    <option>High</option>
                                                    <option>Low</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">+ WO</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="work-orders" class="section" aria-labelledby="work-orders-heading">
                    <div class="section-head">
                        <div>
                            <span class="eyebrow">Execution</span>
                            <h2 id="work-orders-heading">Work Orders</h2>
                        </div>
                        <span class="section-meta mono">{{ $workOrders->count() }} orders</span>
                    </div>

                    <div class="panel">
                        <div class="table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>WO #</th>
                                        <th>Asset</th>
                                        <th>Plan</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Return / Notes</th>
                                        <th class="col-action-lg">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($workOrders as $wo)
                                    @php
                                        $statusClass = match ($wo->status) {
                                            'Closed' => 'pill-ok',
                                            'Submitted' => 'pill-info',
                                            'In progress' => 'pill-warn',
                                            default => 'pill-neutral',
                                        };
                                        $priorityClass = match ($wo->priority ?? '') {
                                            'High' => 'pill-danger',
                                            'Medium' => 'pill-warn',
                                            'Low' => 'pill-neutral',
                                            default => 'pill-neutral',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="cell-code">{{ $wo->wo_number }}</td>
                                        <td class="cell-code">{{ $wo->asset_code }}</td>
                                        <td class="cell-code">{{ $wo->plan_code }}</td>
                                        <td class="cell-strong">
                                            {{ $wo->title }}
                                            @if(!empty($wo->priority))
                                                <span class="cell-sub"><span class="pill {{ $priorityClass }}">{{ $wo->priority }} priority</span></span>
                                            @endif
                                        </td>
                                        <td><span class="pill {{ $statusClass }}">{{ $wo->status }}</span></td>
                                        <td class="cell-clip">{{ $wo->return_reason ?? $wo->completion_notes ?? '-' }}</td>
                                        <td class="col-action-lg">
                                            @if($wo->status !== 'Closed')
                                                <form method="POST" action="{{ route('cmms.wo.transition', $wo->id) }}" class="transition-form">
                                                    @csrf
                                                    <select name="action" class="field-sm" aria-label="Work order action for {{ $wo->wo_number }}">
                                                        <option value="start">Start (In progress)</option>
                                                        <option value="submit">Submit</option>
                                                        <option value="return">Return (Chief Eng)</option>
                                                        <option value="close">Close (Chief Eng)</option>
                                                    </select>
                                                    <input type="text" name="return_reason" class="field-sm" placeholder="Return reason" aria-label="Return reason for {{ $wo->wo_number }}">
                                                    <input type="number" step="0.1" name="actual_completed_hours" class="field-sm" placeholder="Actual hrs" aria-label="Actual completed hours for {{ $wo->wo_number }}">
                                                    <button type="submit" class="btn btn-secondary btn-sm">Apply</button>
                                                </form>
                                            @else
                                                <span class="muted">Archived ({{ $wo->approved_by ?? 'Closed' }})</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="spares" class="section" aria-labelledby="spares-heading">
                    <div class="section-head">
                        <div>
                            <span class="eyebrow">Inventory</span>
                            <h2 id="spares-heading">Spare Parts &amp; Stock Issue</h2>
                        </div>
                        <span class="section-meta mono">{{ $spares->count() }} items</span>
                    </div>

                    <div class="panel">
                        <div class="table-wrap">
                            <table class="data-table data-table--compact">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Part Name</th>
                                        <th>Stock</th>
                                        <th>Min</th>
                                        <th>Issue Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($spares as $sp)
                                    @php
                                        $isLow = (int) $sp->quantity_in_stock <= (int) $sp->minimum_stock;
                                    @endphp
                                    <tr>
                                        <td class="cell-code">{{ $sp->part_code }}</td>
                                        <td class="cell-strong">{{ $sp->name }}</td>
                                        <td>
                                            <span class="mono cell-strong">{{ $sp->quantity_in_stock }}</span>
                                            <span class="muted">{{ $sp->unit }}</span>
                                            @if($isLow)
                                                <span class="pill pill-warn" style="margin-left: 6px;">Low stock</span>
                                            @endif
                                        </td>
                                        <td class="mono">{{ $sp->minimum_stock }} <span class="muted">{{ $sp->unit }}</span></td>
                                        <td>
                                            <form method="POST" action="{{ route('cmms.spare.issue') }}" class="inline-form">
                                                @csrf
                                                <input type="hidden" name="spare_item_id" value="{{ $sp->id }}">
                                                <input type="number" name="quantity" min="1" value="1" class="field-sm field-qty" aria-label="Issue quantity for {{ $sp->part_code }}">
                                                <button type="submit" class="btn btn-primary btn-sm">Issue</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section id="audit" class="section" aria-labelledby="audit-heading">
                    <div class="section-head">
                        <div>
                            <span class="eyebrow">Governance</span>
                            <h2 id="audit-heading">Recent Audit Trail</h2>
                        </div>
                        <span class="section-meta mono">{{ $audits->count() }} recent entries</span>
                    </div>

                    <div class="panel">
                        <div class="table-wrap">
                            <table class="data-table data-table--compact">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Actor</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                        <th>Target</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($audits as $a)
                                    <tr>
                                        <td class="mono">{{ $a->created_at }}</td>
                                        <td class="cell-strong">{{ $a->actor_name }}</td>
                                        <td><span class="pill pill-neutral">{{ $a->actor_role }}</span></td>
                                        <td class="cell-code">{{ $a->action }}</td>
                                        <td class="cell-code">{{ $a->target_code }}</td>
                                        <td class="cell-clip">{{ $a->details }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
