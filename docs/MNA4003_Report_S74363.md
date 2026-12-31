| Google Docs typography directive | Required setting |
|---|---|
| Font family | **Times New Roman** |
| Body text | **12 pt** |
| Line spacing | **1.15–1.5** (1.15 for tables; 1.5 for body if space allows) |
| Heading hierarchy | Clean **Heading 1 / Heading 2 / Heading 3** hierarchy |
| Tables | Structured Markdown tables imported as Google Docs tables |
| Scoring layout | **No rubric scoring boxes, mark grids or score tables** |
| Page limit | **15 pages maximum**; page breaks are marked in the source |

*Page 1 of 15*

# MNA4003 Individual Final Project

## AI-Assisted Ship Computerized Maintenance Management System (CMMS)

### Fictional Vessel: OSV Apex Endeavour

**Final Technical Report and Evidence Package**

| Field | Detail |
|---|---|
| Student | MUHAMMAD AZNAN BIN OSMAN (S74363) |
| Lecturer | DR ANUAR ABU BAKAR |
| Course | MNA4003 (Semester 1 2026/2027) |
| Assessment | Individual final project; reference FE-MNA4003-S12026-2027 |
| Release baseline | `main` at `f03b572` — “Fix HTTPS/fallback asset delivery and rename vessel to OSV Apex Endeavour” |
| Public URL | `https://cmms-s74363.onrender.com/` |
| Report date | 20 December 2026 |
| Use classification | Educational prototype; synthetic data only; not approved for shipboard, commercial, class-society or flag-State use |

## Declaration

I declare that this report and the CMMS prototype are my individual work. AI assistance was used for code review, defect correction, tooling setup and report drafting as disclosed on pages 7–8; I reviewed outputs and remain responsible for the submission. The vessel, personnel, assets, maintenance plans, work orders, spare stock, movements and audits are synthetic training data, not records from a real ship or company. No confidential crew, commercial or vessel data is included. I authorise assessment and retention for MNA4003.

**Signed:** MUHAMMAD AZNAN BIN OSMAN (S74363)  
**Date:** 20 December 2026

<!-- PAGE BREAK -->

*Page 2 of 15*

## Executive Summary

This project delivers a Laravel 13 teaching prototype of a ship Computerized Maintenance Management System for the fictional **OSV Apex Endeavour**. It combines an asset register, calendar/running-hour/dual maintenance plans, role-gated work orders, spare-stock issue transactions and an audit trail. Seeded data contains **10 assets, 8 plans (3 calendar, 3 hour-based, 2 dual), 6 work orders, 6 spare items and 4 users across Chief Engineer, Technician and Viewer roles**. Due logic is: calendar `today >= next_due_date`; running-hour `current_hours >= last_completed_hours + interval_hours`; dual uses **OR**. Equality is due and dates use `Asia/Kuala_Lumpur`.

**Verified position.** Eight migrations ran locally; seeded counts match the design; the only automated tests pass (**2 passed, 2 assertions**); local audit rows evidence work-order start/submit and spare issues. Code inspection confirms role checks, CSRF-protected forms, validation, transactions, row locks and stock guards. Real defects fixed during development included a model syntax error, a completion-notes key error, duplicate-email seeding, a missing test key and missing test tables. **Limitations:** there is no login/authentication, so roles are a session selector; the public URL returned **502/no-deploy** at 12:42 UTC and later timed out after 20 s; PostgreSQL, Cloudflare Tunnel, backup restore and comprehensive tests are not evidenced. Laravel Boost tooling/skills were stashed, not committed; clean install removes Boost/MCP though stale vendor packages remain. Unsupported claims are marked `[VERIFY / PENDING]`.

## Screenshot Checklist

*All items are capture-required; exact placeholder positions appear in the relevant sections.*

| Web ID | Web evidence | WSL ID | Terminal evidence |
|---|---|---|---|
| WEB-01 | Dashboard: header, KPIs, role | WSL-01 | PHP/Composer/Node/npm/Docker versions |
| WEB-02 | Plan due/scheduled boundaries | WSL-02 | Migration status and seeded counts |
| WEB-03 | Work-order table and actions | WSL-03 | PHPUnit output and test inventory |
| WEB-04 | Spare stock and issue form | WSL-04 | Routes and role-gate code lines |
| WEB-05 | Audit trail and movements | WSL-05 | Branch, release and stashes |
| WEB-06 | Welcome/landing page | WSL-06 | Boost/MCP mismatch and stashed config |
| WEB-07 | Mobile and keyboard focus | WSL-07 | Docker scripts and live curl failure |
| WEB-08 | Viewer write blocked (403) | WSL-08 | Schema, audits and movements |
| WEB-09 | Validation/business-rule alert | WSL-09 | Vite manifest and local HTTP 200 |
| WEB-10 | Plan fields after closure | WSL-10 | Backup/integrity rehearsal status |

<!-- PAGE BREAK -->

*Page 3 of 15*

## Vessel Scope, Users and Maintenance Rules

**Rubric alignment: C1, C3.** Scope is one synthetic offshore support vessel, **OSV Apex Endeavour**: machinery/safety asset register, criticality, running-hour meters where fitted, maintenance intervals, role-gated work order handover, spare allocation and local audit. Out of scope: real telemetry, purchasing, document control, predictive analytics, multi-vessel tenancy and statutory/class certification. The prototype is for training demonstration, not shipboard or commercial operation.

### Seeded Assets (10)

| Asset | System / location | Criticality | Hours |
|---|---|---|---:|
| AST-001 Port Main Engine | Propulsion / Main Engine Room | Critical | 1450 |
| AST-002 Starboard Main Engine | Propulsion / Main Engine Room | Critical | 1420 |
| AST-003 Port Gearbox | Transmission / Gearbox Compartment | High | 1450 |
| AST-004 Starboard Gearbox | Transmission / Gearbox Compartment | High | 1420 |
| AST-005 Generator Set No. 1 | Electrical / Auxiliary Engine Room | Critical | 2180 |
| AST-006 Bilge Pump | Bilge / Engine Room Lower Deck | High | No meter |
| AST-007 Fire Pump | Fire Safety / Engine Room Lower Deck | Critical | No meter |
| AST-008 Steering Hydraulic Unit | Steering / Steering Gear Flat | Critical | 980 |
| AST-009 Sea-Water Cooling Pump | Cooling / Engine Room Starboard | High | 1890 |
| AST-010 Air Compressor | Pneumatics / Engine Room Port Side | Medium | 640 |

### Users, Roles and Boundaries

| Seeded user | Role | Permitted actions | Explicit boundary |
|---|---|---|---|
| Chief Eng. Harith | Chief Engineer | Switch role; create/start/submit/return/close WO; issue spare | Return/close only `Submitted` WOs |
| Tech. Danish | Technician | Switch role; create/start/submit WO; issue spare | Cannot return/close submitted WO |
| Viewer Amir | Viewer | View dashboard; switch role (demo only) | All write routes return HTTP 403 |
| Test User | Viewer | Test/demo account | Not a real authenticated identity |

**Data scope.** Local snapshot: 10 assets, 8 plans, 6 work orders (2 Closed, 1 In progress, 1 Open, 2 Submitted), 6 spares, 2 movements, 4 audits. `VesselCmmsSeeder` supplies all data; it is synthetic. Dashboard/config display `OSV Apex Endeavour`, but a migration default and unused controller variable still read “Training Vessel Seri Ilmu” (cleanup limitation, page 14).

<!-- PAGE BREAK -->

*Page 4 of 15*

## Maintenance Rules and Requirements Traceability

### Due Rules and Seeded Boundary Evidence

| Trigger | Rule in `CmmsController.php:44–74` | Seeded example (20 Dec 2026) |
|---|---|---|
| Calendar | `today >= next_due_date` | MP-001 (01 Dec) and MP-002 (10 Dec) due; MP-003 (25 Dec) scheduled |
| Running-hour | `current_hours >= last_completed_hours + interval_hours` | MP-004: 2180 ≥ 1930+250 → **due**; MP-005: 1890 < 1600+300 → scheduled |
| Dual (OR) | Calendar condition **or** hour condition | MP-007 due (past date and 1450 ≥ 1450); MP-008 scheduled (28 Dec future; 1420 < 1450) |
| Missing baseline | Hour condition false when interval/last hours absent | Bilge/fire pumps have no hour meters; no explicit missing-baseline warning is shown |

Dates use `Asia/Kuala_Lumpur`. Plans show `Due / Action Needed` or `Scheduled`; inclusive equality prevents a due item being missed. There is no separate “Overdue” label. Boundary arithmetic was checked in code and seeded data; automated feature tests are pending `[VERIFY / PENDING]`.

[WEB SCREENSHOT: WEB-02 | Page 4 – Maintenance rules | Due/scheduled plan boundaries | Capture the plan table highlighting MP-001, MP-002, MP-004 and MP-007 as due and MP-005/MP-008 as scheduled]

### Requirements-to-Evidence Traceability

| Ref | Requirement / claim | Evidence | Status |
|---|---|---|---|
| R1 | One synthetic vessel, 10 assets, 3 roles | Seeder, `config/cmms.php`, views, controller roles | Verified counts/code; screenshots pending |
| R2 | Calendar/hour/dual OR scheduling | `CmmsController.php:44–74`; plan columns | Code/data checked; tests pending |
| R3 | Role-gated lifecycle | `CmmsController.php:152–243`; `authorizeRole()` | Code/local audits; matrix tests pending |
| R4 | No duplicate active WO per plan | Plan lock + active check, lines 111–121 | Code present; concurrency test pending |
| R5 | Stock cannot go negative | Locked stock guard, lines 258–265 | Code/local audit; negative test pending |
| R6 | Audit and stock movements | Audit lines 137/231/280; movements 269 | 4 audits, 2 movements present |
| R7 | Responsive accessible UI | `theme.css`; skip link/ARIA in views | Local observation; final capture pending |
| R8 | Containerised HTTPS deployment | `Dockerfile`, `start.sh`, trusted proxy | Live URL failing; unverified |
| R9 | Real authentication/authorisation | No login route; session role switch | **Not implemented** |
| R10 | PostgreSQL, Cloudflare Tunnel, backup/restore | Absent from repo/config | **Deviation/not evidenced** |
| R11 | AI governance and MCP fallback | Pages 7–8; stash config; session records | Partial; logs/approval pending |
| R12 | Complete reproducible evidence | This report; screenshot/command checks | Captures/submission checks pending |

<!-- PAGE BREAK -->

*Page 5 of 15*

## Database Schema and Integrity

**Rubric alignment: C2, C3.** Eight migrations exist (three Laravel foundations, five CMMS upgrades). Core entities use integer primary keys and timestamps.

| Entity | Key fields / relationships | Constraint notes |
|---|---|---|
| `assets` | `asset_code` unique; `vessel_name`, `category`, `subsystem`, `location`, `criticality`, `status`, `has_hour_meter`, `current_hours` | Hour value nullable decimal; criticality/status are strings |
| `maintenance_plans` | `plan_code` unique; FK `asset_id` cascade delete; `trigger_type`, `interval_days`, `next_due_date`, `interval_hours`, `last_completed_date`, `last_completed_hours`, `is_active` | Interval days default 30; hour fields nullable |
| `work_orders` | `wo_number` unique; FK `asset_id` cascade delete; FK `maintenance_plan_id` null on delete; `priority`, `status`, `assigned_to`, `return_reason`, `completion_notes`, `actual_completed_date`, `actual_completed_hours`, `approved_by`, `approved_at` | Status/priority enforced by controller validation, not SQL checks |
| `spare_items` | `part_code` unique; FK `asset_id` nullable, null on delete; `unit`, `quantity_in_stock`, `minimum_stock` | No database check against negative stock |
| `spare_movements` | FK `spare_item_id` cascade; FK `work_order_id` nullable, null on delete; `quantity_delta`, `actor_name`, `actor_role`, `reason` | Negative delta records issue |
| `audit_logs` | `actor_name`, `actor_role`, `action`, `target_type`, `target_code`, `details` | Actor is free text; no FK/immutability |
| `users` | Laravel fields plus `role` default `Viewer` | No login UI or active authentication |

```text
users (role label only)       audit_logs (actor text, no FK)
assets 1──* maintenance_plans 1──* work_orders
assets 1──* spare_items 1──* spare_movements *──0..1 work_orders
```

**Strengths.** Foreign keys enforce asset/plan/WO/spare-movement links; unique codes prevent duplicates; seeding is idempotent (update-or-create). `DB::transaction()` wraps multi-step writes: WO creation locks the plan row (active-WO check), transitions lock the WO row, spare issue locks stock and atomically writes stock update, negative movement and audit. Validation checks required fields, enumerated role/action/priority, IDs, date/numeric formats and positive issue quantity. Stock is re-checked under lock before decrement.

**Weaknesses.** Status, role, trigger type and non-negative stock lack SQL `CHECK` constraints. Cascading asset deletion would erase plans/WOs/movements; deletion is not exposed in UI but remains a schema risk. Audit actors are mutable text; SQLite suits demonstration but not multi-writer production. No backup, rollback or PostgreSQL run is evidenced. Foreign-key enforcement in SQLite was not separately tested `[VERIFY / PENDING]`.

[WSL TERMINAL SCREENSHOT: WSL-02 | Page 5 – Database integrity | Migration status and row counts | Run php artisan migrate:status and sqlite3 database/database.sqlite queries showing counts for users, assets, maintenance_plans, work_orders, spare_items, spare_movements and audit_logs]

[WSL TERMINAL SCREENSHOT: WSL-08 | Page 5 – Schema and audit evidence | Constraints, audit actions and movements | Run sqlite3 database/database.sqlite ".schema"; SELECT action, COUNT(*) FROM audit_logs GROUP BY action; and SELECT part_code, quantity_delta, reason FROM spare_movements JOIN spare_items ON spare_items.id = spare_movements.spare_item_id]

<!-- PAGE BREAK -->

*Page 6 of 15*

## Lifecycle Logic and Transaction Behaviour

### Work-Order State Machine

```text
Open ──start (Chief/Technician)──▶ In progress ──submit (Chief/Technician)──▶ Submitted
 ▲                                      ▲                                      │
 └──────────── return (Chief + reason) ─┴──────────────────────────────────────┤
                                                                               └──close (Chief)──▶ Closed
```

| Action | From | Role | Guard / side effects |
|---|---|---|---|
| Create WO | Plan selected | Chief/Technician | Validates plan/priority; rejects existing `Open`/`In progress`/`Submitted` WO for same plan; creates `WO-YYYYMMDDHHMMSS-rand`, status `Open`, audit `CREATE_WORK_ORDER` |
| `start` | `Open` | Chief/Technician | Sets `In progress`; audit `WO_START` |
| `submit` | `In progress` | Chief/Technician | Stores notes (default if blank), completion date (default today vessel time), optional actual hours; sets `Submitted`; audit `WO_SUBMIT` |
| `return` | `Submitted` | Chief Engineer | Non-blank reason required before transaction; sets `In progress`; audit `WO_RETURN` |
| `close` | `Submitted` | Chief Engineer | Sets `Closed`, `approved_by`, `approved_at`; updates plan; audit `WO_CLOSE` |

On closure, `next_due_date = actual_completed_date + interval_days`, `last_completed_date = actual_completed_date`, and `last_completed_hours = actual_completed_hours ?? existing baseline`. Omitting actual hours preserves the old baseline, so running-hour next due may not advance correctly. Using completion date rather than close date supports back-dated work; this is untested. A return keeps prior completion values until resubmission overwrites them.

Spare issue validates positive integer quantity and existing spare, locks the row, rejects insufficient stock, subtracts quantity, records negative movement and `ISSUE_SPARE` audit atomically. It does not require the linked WO to be open or to match the spare asset; a spare can be issued to a closed/unrelated WO. State guards block repeated submit/close; duplicate active WO is checked inside a transaction. Concurrent create/issue/close, close-lock and full lifecycle tests are not yet run `[VERIFY / PENDING]`.

[WEB SCREENSHOT: WEB-04 | Page 6 – Spare stock | Inventory and low-stock state | Capture SPR-003 at minimum and SPR-005 below minimum with the issue form and stock columns]

[WEB SCREENSHOT: WEB-05 | Page 6 – Traceability | Audit trail and movements | Capture the audit trail showing ISSUE_SPARE, WO_START and WO_SUBMIT alongside spare movement deltas]

[WEB SCREENSHOT: WEB-03 | Page 6 – Lifecycle logic | Work-order table and controls | Capture Work Orders showing Open, In progress, Submitted and Closed with role-dependent actions and return reason field]

[WEB SCREENSHOT: WEB-10 | Page 6 – Closure result | Plan updated after close | Capture a plan after closing a submitted WO, showing last completed date, next due date and completion fields]

<!-- PAGE BREAK -->

*Page 7 of 15*

## AI Workflow, Tooling and Bounded Roles

**Rubric alignment: C4.** AI was an auditable aid, not an authority for maintenance or safety decisions. Stash commit `899a928` (base `3facfd7`) contains `.mcp.json`, `boost.json`, `opencode.json`, `.agents/skills/` and rules. `boost.json` lists agents `claude_code` and `opencode`, plus skills `infer-conventions`, `deploying-to-cloud`, `laravel-best-practices`, `testing-best-practices` and `tailwindcss-development`. These are MIT Laravel ecosystem skills, not original maritime procedures or class-approved instructions. **None is tracked in current `main`.**

| Role | Scope | Hard boundary | Evidence / gap |
|---|---|---|---|
| A — Implementation assistant | Inspect code/logs; explain Laravel; propose minimal patches; seed/test setup; draft UI/report | No production credentials/deploy; no invented passes; no policy change without review; no destructive DB action | Agents configured in stash; session prompts/model IDs incomplete `[VERIFY / PENDING]` |
| B — Review/verification assistant | Read-only review; edge cases/security; test design; command interpretation; evidence checklist | Must report defects before tests; cannot certify safety, class or live availability | Skill exists; historical invocation log and approval pending |

**Reusable skill.** `.agents/skills/testing-best-practices/SKILL.md` (author `laravel`, MIT; in stash `899a928`) is the reusable procedure. It instructs: read code and nearby tests; enumerate every branch/calculation/authorization; report defects before tests; test observable contracts; follow project conventions; run the narrowest relevant suite; check review rules. Companion `laravel-best-practices` requires consistent patterns, version checks and explicit deviations. It informed this verification plan, but invocation evidence and adapted project tests remain `[VERIFY / PENDING]`.

### Laravel Boost MCP: Root Cause and Fallback

| Item | Evidence |
|---|---|
| Config | `.mcp.json` and `opencode.json` in stash `899a928` run `wsl.exe /usr/bin/php8.5 /home/aznan/laravel/CMMS_S74363/artisan boost:mcp`; these files are absent from `main` |
| Current mismatch | Release `f03b572` omits `laravel/boost` from `composer.json`/`composer.lock`; stale local `vendor`/bootstrap cache still hold Boost v2.11.2, MCP v1.4.0, roster and related packages |
| Root cause | Boost install was captured in stash `885a921` (tracked `AGENTS.md`, `CLAUDE.md`, composer files) and `899a928`; the release omitted it. Fresh `composer install` would remove seven packages including Boost/MCP, so `boost:mcp` disappears. The WSL absolute-path command is also non-portable |
| Fallback | Direct read-only repo inspection, shell, PHPUnit, SQLite read queries, browser/Playwright and official docs checks. This is not proof of a read-only MCP; approvals and clean-clone reproduction are `[VERIFY / PENDING]` |
| Remediation | On a clean branch add `laravel/boost` to `require-dev`, commit lock/config or formally document fallback, install/commit skills/config, verify after clean install and replace Windows-specific command. Not yet applied |

[WSL TERMINAL SCREENSHOT: WSL-06 | Page 7 – Boost MCP root cause | Dependency and stash mismatch | Run composer show laravel/boost laravel/mcp; composer install --dry-run; git status --short --branch; git stash list --stat; git ls-tree -r --name-only 899a928 | grep -E '\.mcp\.json|boost\.json|opencode\.json|SKILL\.md']

<!-- PAGE BREAK -->

*Page 8 of 15*

## Six Substantive AI Decision Records

Reconstructed from commits, local logs, database inspection and retained session observations. Exact prompts/model IDs must be added from chat logs where absent; unsupported fields are `[VERIFY / PENDING]`.

**DR-01 — Scope and foundation.** *Input:* build a ship CMMS showing planning/work-order control. *AI proposal:* Laravel 13 + Blade + SQLite, synthetic OSV Apex Endeavour, role dashboard; seed/migrations across `3283da4`, `1f32ab4`, `51452ea`, `3facfd7`, `f03b572`. *Decision:* accept one-vessel teaching prototype; reject telemetry/purchasing/class workflows. *Evidence:* 8 migrations, 10 assets, 8 plans, 6 WOs/spares; counts verified. *Status:* scope verified; final captures pending.

**DR-02 — Defect correction and idempotent seeding.** *Observed defects:* model syntax error, `Undefined array key "completion_notes"` (controller line 188), `UNIQUE constraint failed: users.email`, missing test `APP_KEY`, `no such table: assets`. *AI proposal:* check nullable completion input, update-or-create seeding, test key/database setup and `RefreshDatabase`; fixed in `3283da4`/`2cf12a5` with guard at `CmmsController.php:186–191`. *Decision:* accept minimal fixes; retain seeded viewer accounts. *Verification:* 2 tests pass, 2 assertions; negative tests absent. *Status:* fixes evidenced; test depth pending.

**DR-03 — Due-calculation semantics.** *Input:* due when date reached or hours reached. *AI proposal:* inclusive comparisons and dual **OR** at `CmmsController.php:44–74`, vessel timezone. *Decision:* accept OR/equality; reject AND and exclusive comparisons (MP-004 at 2180/2180 must be due). *Verification:* MP-001/002/004/005/007/008 arithmetic checked in seeded data; automated boundaries not written. *Status:* implemented; tests `[VERIFY / PENDING]`.

**DR-04 — Role boundary versus authentication.** *Input:* Chief/Technician/Viewer permissions. *AI proposal:* `authorizeRole()` server gates (`CmmsController.php:26–29`), Chief-only return/close, Chief/Technician create/start/submit/issue, CSRF forms. *Decision:* accept server gates but reject claiming them as authentication; no login added; role selector remains a stated demo weakness. *Verification:* code/routes inspected; negative role/CSRF matrix pending. *Status:* partial control; major limitation disclosed.

**DR-05 — Render HTTPS/assets fallback.** *Input:* HTTPS/asset issue and public URL failure. *AI proposal:* `trustProxies(at: '*')`, built Vite manifest/fallback CSS in `f03b572`; noted unused legacy `vesselName`. *Decision:* accept prototype fix, reject broad proxy trust for production and reject fabricating a live pass. *Verification:* local files inspected; public curl logged 502/no-deploy then timeout; no success. *Status:* partial; proxy hardening, cleanup and live check pending.

**DR-06 — Boost MCP root cause and fallback.** *Tool/model:* OpenCode CLI, displayed model `opencode/deepseek-v4.1-flash-free`, 20 Dec 2026. *Input:* C4 evidence request. *AI proposal:* compare manifest/vendor/cache/stash; found stashed Boost config and `wsl.exe` absolute path; drafted report. *Decision:* accept repo/test/browser fallback; reject claiming MCP works from stale vendor or guessing config/secrets. *Verification:* dry-run removes seven packages including Boost/MCP; stash inspected; clean-clone check pending. *Status:* evidence-backed root cause; approval pending.

[WSL TERMINAL SCREENSHOT: WSL-05 | Page 8 – Release and AI evidence | Branch, release commit and stashes | Run git status --short --branch; git log --oneline -6; git stash list --stat; show main at f03b572 and stash entries 885a921/899a928]

<!-- PAGE BREAK -->

*Page 9 of 15*

## Security, Robustness and Control Review

**Rubric alignment: C6, C7.** This is a teaching demonstrator, not a hardened system. Controls are credited only where code exists; gaps are explicit.

| Control | Implemented mechanism | Test / assessment |
|---|---|---|
| CSRF | Laravel web middleware; Blade `@csrf` on POST forms | Code present; live CSRF negative test pending |
| Validation | Role/action/priority enums; IDs; date/numeric formats; quantity ≥ 1; return reason; max lengths | Controller validation present; payload suite pending |
| Authorisation | Server-side RBAC gates: `authorizeRole()` + 403; Chief-only return/close | Gates present; roles session-selected, not authenticated |
| SQL injection | Query Builder parameterised queries; row locks; no raw user SQL | Code review only; injection tests pending |
| XSS | Blade escaped `{{ }}` output; attribute helpers | Review only; XSS payload test pending |
| Atomicity | `DB::transaction` on create/transition/issue; row locks on plan/WO/spare | Sound design; concurrency/rollback tests pending |
| Duplicates | Active WO check + row lock; state guards | Code present; parallel tests pending |
| Stock invariant | Locked spare row; insufficient-stock redirect; negative delta movement | Local actions observed; boundary/concurrency tests pending |
| Audit trail | Actor/action/target/details rows for actions | Useful demo trace; mutable DB, no immutable log/retention |
| Config/transport | `.env` gitignored; placeholder example; local `APP_DEBUG=true`; `trustProxies('*')`; URL fix `f03b572` | No secrets in report; debug false and narrowed proxy trust unverified |

### Principal Gaps

1. **No authentication/session login.** Anyone reaching the app can switch to Chief Engineer; role control is demonstrative only.
2. **Spoofable identity.** Role is a session string; audit actor names are mapped locally and not non-repudiable.
3. **No rate limiting, lockout, password policy, API auth or audit tamper protection.**
4. **Deployment hardening missing:** broad proxy trust, PHP built-in server, SQLite, debug mode; no CSP/security headers or penetration test.
5. **Business logic:** submitter may also close; spare issue does not enforce WO state/asset compatibility; omitted completion hours may leave hour baseline stale.
6. **No backup/restore or disaster-recovery test;** recovery runbook on page 12 is untested.

[WSL TERMINAL SCREENSHOT: WSL-04 | Page 9 – Role enforcement | Routes and role-gate lines | Run php artisan route:list --except-vendor and nl -ba app/Http/Controllers/CmmsController.php | sed -n '20,40p;100,150p;152,230p;246,292p' showing server-side RBAC gates]

[WEB SCREENSHOT: WEB-08 | Page 9 – Access control | Viewer write blocked | Set role Viewer and attempt a direct POST to /work-orders or /spares/issue, capturing HTTP 403]

[WEB SCREENSHOT: WEB-09 | Page 9 – Validation feedback | Error alert | Trigger blank return reason or insufficient stock and capture the red alert]

<!-- PAGE BREAK -->

*Page 10 of 15*

## Verification Evidence: PHPUnit, Browser Checks and TC01–TC20

**Executed tests (20 Dec 2026):** `php artisan test --compact` reported **2 passed (2 assertions)**: `ExampleTest` asserts seeded `GET /` is 200; `Unit/ExampleTest` asserts `true`. These are smoke checks only—no formula, lifecycle, role, stock, CSRF, concurrency or restore assertions exist. This is the largest verification gap `[VERIFY / PENDING]`.

**Browser/Playwright:** local review observed four KPI cards, role selector, plan/WO/spare/audit sections, skip link, focus-visible and reduced-motion rules; final 1440×900 and 390×844 captures remain pending.

| ID | Test case | Observed / expected status (20 Dec 2026) |
|---|---|---|
| TC01 | Fresh migrate + seed baseline | 8 migrations ran; local counts verified; repeatable test pending |
| TC02 | `GET /` dashboard | **Automated pass** (HTTP 200); second unit test true |
| TC03 | Past calendar due | MP-001/002 due in code/data; test pending |
| TC04 | Calendar equality boundary | Inclusive code inspected; test pending |
| TC05 | Running hours below target | MP-005 1890 < 1900 → scheduled; test pending |
| TC06 | Running-hours equality | MP-004 2180 ≥ 2180 → due; test pending |
| TC07 | Dual OR | MP-007 due; MP-008 scheduled; test pending |
| TC08 | Missing hour baseline warning | Not implemented; gap |
| TC09 | Explicit Overdue label | Not implemented; gap |
| TC10 | Valid lifecycle to Closed | Guards present; local `WO_START`/`WO_SUBMIT`; full test pending |
| TC11 | Invalid transition rejected | Guard redirects with error; test pending |
| TC12 | Return reason/Chief only | Guard present; negative test pending |
| TC13 | Close advances plan | Formula lines 217–226; hours fallback risk; test pending |
| TC14 | Role matrix | Gates present; automated matrix pending |
| TC15 | Real authentication | No login; free role switch — **fails** |
| TC16 | Duplicate active WO blocked | Lock/check present; concurrency test pending |
| TC17 | Spare issue updates stock/audit | Code/local `ISSUE_SPARE` ×2 and 2 movements; test pending |
| TC18 | Insufficient/zero/negative stock rejected | Validation/lock present; test pending |
| TC19 | CSRF/XSS/validation negative tests | Controls present; test/scan pending |
| TC20 | Deployment/HTTPS/assets | Live 502 then timeout; **unverified** |

[WSL TERMINAL SCREENSHOT: WSL-03 | Page 10 – Automated tests | PHPUnit result and inventory | Run php artisan test --compact and rg -n "function test_" tests, showing 2 passed / 2 assertions and both test names]

[WSL TERMINAL SCREENSHOT: WSL-09 | Page 10 – Build/local check | Vite manifest, CSS and local 200 | Run npm run build; ls -l public/build/manifest.json public/css/theme.css; start php artisan serve and curl -sS -I http://127.0.0.1:8000/ showing HTTP 200]

<!-- PAGE BREAK -->

*Page 11 of 15*

## UI/UX, Accessibility and Usability

**Rubric alignment: C5.** The app uses an “Engineering Heritage” console theme: dark navigation rail, warm paper-toned surface, serif display headings, monospace operational data and status pills. The report follows the Times New Roman directive; the UI uses Instrument Sans/Inter and JetBrains Mono with system fallbacks.

| Area | Design choice | Assessment |
|---|---|---|
| Structure | Sidebar anchors: Overview, Plans, Work Orders, Spares, Audit; vessel name and role in header | Clear single-page flow for demo; final capture pending |
| Hierarchy | KPI cards then plan/WO/spare tables and audit section | Scan-first operational layout; verify labels/counts in screenshot |
| Roles | Header selector; role-dependent controls; success/error alerts | Useful teaching RBAC; selector is not authentication; server gates exist |
| Forms | Inline priority/assignee/quantity/hours/reason fields; labels/ARIA per row; CSRF | Compact; dense tables may be heavy on mobile; error-state capture pending |
| Responsive | Breakpoints 1100/900/640 px; scroll wrappers/stacked panels; no horizontal page overflow intended | Designed for laptop/tablet; 1440×900 and 390×844 verification pending |
| Accessibility | Skip-to-content; visible `:focus-visible`; text status labels; reduced-motion rule | Keyboard path supported in code; full tab/screen-reader/contrast audit not performed |
| Feedback | Flash alerts with `role=status`/`role=alert`; status pills include text | Empty/zero-row states not designed; long text overflow needs testing |

**Strengths.** Single-screen navigation reduces depth; KPI cards surface urgency; action controls plus audit trace demonstrate least-privilege intent. **Limitations.** No login, notifications, search/filter, pagination, asset detail view, print/handover output, bulk actions or real user testing with marine engineers. Long tables will scale poorly. Usability claims rest on heuristics and developer browser review; no formal WCAG audit. Final screenshots, keyboard walkthrough and contrast check are `[VERIFY / PENDING]`.

[WEB SCREENSHOT: WEB-01 | Page 11 – UI overview | Desktop dashboard 1440×900 | Capture vessel header, active role, four KPI cards, sidebar and first plan rows with no clipping]

[WEB SCREENSHOT: WEB-06 | Page 11 – Welcome page | Vessel identity | Capture OSV Apex Endeavour landing page with value proposition, feature cards and call-to-action]

[WEB SCREENSHOT: WEB-07 | Page 11 – Responsive/accessibility | Mobile and keyboard focus | Capture 390×844 layout and a focused control or visible skip link with focus outline]

<!-- PAGE BREAK -->

*Page 12 of 15*

## Deployment Architecture, Recovery and Operational Readiness

**Rubric alignment: C8.** Target differs from repository reality.

```text
Browser ─▶ Render URL/proxy ─▶ Docker (php:8.5-cli + built-in server :PORT)
                              ├─ Laravel 13 + Vite build/fallback CSS
                              ├─ SQLite database/database.sqlite
                              └─ start.sh: migrate, seed || true, caches
Proposed (not implemented): PostgreSQL + persistent disk + backups + specific proxy trust (+ Cloudflare Tunnel)
```

| Element | Verified repository/runtime fact | Gap / deviation |
|---|---|---|
| Container | Multi-stage `Dockerfile` (`composer:2` + `php:8.5-cli`, `pdo_sqlite`); `start.sh` migrate/seed/cache and `php -S` | No Compose/Nginx/FPM; built-in server demo-only; image build unverified |
| Assets | Vite 8 / Tailwind 4; local manifest; `public/css/theme.css` fallback | Build ignored locally; no CI freshness check |
| Database | SQLite touched on boot; migrations/seeder run by `start.sh` | PostgreSQL absent; Render storage may be ephemeral; `seed \|\| true` hides failure; no backup |
| HTTPS/proxy | `trustProxies('*')`; URL fix `f03b572` | Too broad; no forced HTTPS test; live TLS unverified |
| Cloudflare Tunnel | No config/token in repo | Not implemented; never claim active |
| Live service | 20 Dec 2026 12:42 UTC: HTTP 502, `x-render-routing: no-deploy`; later timeout 20 s | No live proof; redeploy/log check required |
| Secrets/config | `.env`/SQLite gitignored; placeholders in `.env.example`; local `APP_DEBUG=true` | Production debug must be false; secrets set in Render only |

### Backup/Restore Runbook (Proposed — not rehearsed)

1. Announce window and pause writes (no maintenance mode exists).
2. Backup: `sqlite3 database/database.sqlite ".backup '/tmp/cmms-backup-$(date +%F-%H%M).sqlite'"`; verify `sqlite3 <backup> "PRAGMA integrity_check;"`.
3. Restore to a clean copy; stop app; run `php artisan migrate:status`, verify counts/key rows and smoke tests; never `migrate:fresh` the only copy.
4. Use a Render persistent disk or managed PostgreSQL; schedule encrypted off-platform backups; PostgreSQL needs `pg_dump -Fc` and tested `pg_restore`.
5. Keep restored instance private until authentication exists; record RTO/RPO. Recovery remains **untested** `[VERIFY / PENDING]`.

[WSL TERMINAL SCREENSHOT: WSL-07 | Page 12 – Deployment/live check | Scripts and Render result | Run sed -n '1,120p' Dockerfile; sed -n '1,120p' docker/start.sh; curl -sS -I --max-time 20 https://cmms-s74363.onrender.com/ showing exact 502/no-deploy or timeout]

[WSL TERMINAL SCREENSHOT: WSL-10 | Page 12 – Recovery | SQLite backup/integrity rehearsal | Run sqlite3 database/database.sqlite ".backup '/tmp/cmms-rehearsal.sqlite'"; sqlite3 /tmp/cmms-rehearsal.sqlite "PRAGMA integrity_check;"; remove copy; mark pending until safe rehearsal]

[WSL TERMINAL SCREENSHOT: WSL-01 | Page 12 – Runtime versions | PHP, Composer, Node, npm and Docker | Run php -v; composer -V; node -v; npm -v; docker --version, showing PHP 8.5.4, Composer 2.9.5, Node v26.13.1, npm 11.20.0 and Docker 29.10.2]

<!-- PAGE BREAK -->

*Page 13 of 15*

## Fifteen-Minute Demonstration Plan and Cost Summary

| Time | Action | Talking point / evidence |
|---|---|---|
| 0:00–2:00 | Open welcome/dashboard; state problem and synthetic scope | Vessel identity; explicitly “training data, not class-approved” |
| 2:00–4:30 | Walk through 10 assets and 8 plans | MP-001/002 overdue; MP-004 equality due; MP-005 below; MP-007 OR due; MP-008 scheduled |
| 4:30–6:30 | Create WO; attempt duplicate for same plan | Show validation, active-WO guard and transaction/lock reasoning |
| 6:30–9:00 | Start → submit → return (blank then valid reason) → resubmit → close | Role restrictions, reason guard, status pills, audit rows; Chief-only close |
| 9:00–10:30 | Show plan update after close; issue spare; trigger low stock | Next due calculation, negative movement, stock decrement, `ISSUE_SPARE` audit |
| 10:30–12:00 | Switch to Viewer; attempt blocked write/403 | Demonstrate server gate; admit selector is not authentication; outline login/policy fix |
| 12:00–13:30 | Show tests, routes/code, Boost MCP root cause/fallback | 2 tests pass; stale vendor vs lock; stashed config/skills; do not claim MCP/live success |
| 13:30–15:00 | State deployment, recovery, AI gaps; Q&A | Show live 502/timeout honestly; summarise limitations and remediation priorities |

### Cost Summary (verified vs pending)

| Category | Position on 20 Dec 2026 | Cost status |
|---|---|---|
| Local stack (PHP, Composer, Laravel, SQLite, Node, Vite/Tailwind, Docker, Playwright, OpenCode) | Used locally; open-source | **USD 0** verified direct spend; no paid invoices retained |
| Render hosting | URL 502/timeout; plan/disk/usage not documented | Actual plan/invoice `[VERIFY / PENDING]` |
| Managed PostgreSQL/backups | Not implemented | No cost evidenced; required for durable production `[VERIFY / PENDING]` |
| Cloudflare Tunnel/domain | Not configured | No expense evidenced; optional `[VERIFY / PENDING]` |
| AI tooling | Config in stash; subscription/API billing absent | No paid spend evidenced; plan/usage `[VERIFY / PENDING]` |
| **Total evidenced** | **USD 0 paid** using local OSS; **not** a claim production is free | Actual budget/charges must be confirmed before submission |

**Cost-control decision.** The prototype is local-first. Production requires budget approval for managed DB, persistent storage/backups, monitoring and AI usage; these remain pending rather than hidden.

<!-- PAGE BREAK -->

*Page 14 of 15*

## Honest Limitations, Deviations and D1–D7 Manifest

1. **No authentication.** Role selector lets anyone become Chief Engineer; add Laravel auth/policies, reset and session hardening (Priority 1).
2. **Live deployment unverified.** Render returned 502/no-deploy then timeout; redeploy, inspect logs, disable debug, verify externally (Priority 1).
3. **Thin automated tests.** Only two example tests (2 assertions); add formula/role/transition/stock/concurrency/CSRF tests from TC01–TC20 (Priority 1).
4. **No backup/restore rehearsal.** SQLite may be ephemeral; configure persistence/DB and test restore (Priority 1).
5. **Topology deviation.** PostgreSQL, Cloudflare Tunnel, Compose/Nginx/FPM absent; container build unverified (Priority 2).
6. **Proxy/debug hardening.** `trustProxies('*')` and local `APP_DEBUG=true` need restriction/disable (Priority 2).
7. **Scheduling gaps.** No Overdue label/missing-baseline warning; closing without actual hours leaves hour baseline stale (Priority 2).
8. **Governance gaps.** Same actor may submit/close; audit mutable; spare issue lacks WO-state/asset compatibility (Priority 2).
9. **Legacy naming.** Migration default/unused controller variable still say “Training Vessel Seri Ilmu”; displayed views use OSV Apex Endeavour (Priority 3).
10. **AI evidence partial.** Boost/MCP config/skills stashed, absent from `main`; clean install removes Boost/MCP; historical prompts/model IDs incomplete (Priority 2).
11. **Skill provenance.** `testing-best-practices` is Laravel-authored MIT content, not original student IP; invocation/adaptation evidence incomplete (Priority 2).
12. **Evidence package incomplete.** Screenshots, actual costs, demo recording and exact local manual cross-references pending (Priority 1).

### D1–D7 Manifest

| ID | Deliverable | Artifact / location | Status / outstanding |
|---|---|---|---|
| D1 | Hosted system | `https://cmms-s74363.onrender.com/` | **Unverified** — 502/no-deploy then timeout |
| D2 | Source and release | GitHub `aznann64/CMMS_S74363`; `main` at `f03b572` | Release local; report untracked; push/public check pending |
| D3 | Technical report | `docs/MNA4003_Report_S74363.md` (this document) | Draft complete; import/PDF/screenshots pending |
| D4 | User/deployment/operations guides | Generic `README.md`; commands in pages 12–13 | Standalone setup/ops guide and tested runbook pending |
| D5 | Test and recovery evidence | 2 tests pass; local counts/audit; runbook proposed | Acceptance tests and restore rehearsal pending |
| D6 | AI provenance | Stashes `885a921`/`899a928`; pages 7–8 | Logs, approvals, skill-use evidence pending |
| D7 | Recording/demonstration | 15-minute script, page 13 | Recorded video/link and final screenshots pending |

**Submission rule:** never convert `[VERIFY / PENDING]` to a pass without executing and retaining evidence; defensible truth takes priority over unsupported polish.

<!-- PAGE BREAK -->

*Page 15 of 15*

## Documentation, Official References and Evidence Provenance

Local MNA4003 sources are authoritative for submission requirements; external references provide technical context. Verified facts were inspected locally on 20 December 2026; unverified items are marked.

| Source | Use | Verified fact vs reference/pending |
|---|---|---|
| `docs/FE-MNA4003-S12026-2027_Student_Manual.pdf` | Assessment, demo, AI/deployment rules | Local official source; exact section citations pending |
| `docs/FE-MNA4003-S12026-2027_Rubric.xlsx` | C1–C9 intent | Local official source; no score grids reproduced |
| `docs/FE-MNA4003-S12026-2027_Student_Templates.docx` | Evidence/template expectations | Local official template; D1–D7 label interpretation pending |
| GitHub: `git@github.com:aznann64/CMMS_S74363.git`; https://docs.github.com/ | Remote and Git guidance | Remote verified; public availability pending |
| Laravel: https://laravel.com/docs | Framework 13.44.1 guidance | Installed version/code verified locally; online docs reference |
| PHP: https://www.php.net/docs.php | Runtime guidance | PHP 8.5.4 verified locally |
| Composer: https://getcomposer.org/doc/ | Dependency/lock management | Composer 2.9.5 and dry-run removal finding verified |
| Vite: https://vite.dev/guide/ | Asset pipeline | Vite ^8 declared; build exists locally; final capture pending |
| Tailwind CSS v4: https://tailwindcss.com/docs | Styling framework | Tailwind ^4 declared; local styles/build reviewed |
| SQLite: https://www.sqlite.org/docs.html | DB and backup mechanics | Schema/counts verified; backup rehearsal pending |
| PostgreSQL: https://www.postgresql.org/docs/current/backup.html | Planned DB/restore reference | **Not implemented**; deviation documented |
| Docker: https://docs.docker.com/ | Container/startup context | Docker 29.10.2 observed; Dockerfile checked; build pending |
| Render: https://render.com/docs | Hosting/proxy context | URL 502/no-deploy then timeout; live success pending |
| Cloudflare: https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/ | Tunnel reference | **Not configured**; reference only |
| Playwright: https://playwright.dev/docs/intro | Browser verification/screenshots | Available/used in development; final capture pending |
| OpenCode: https://opencode.ai/docs/ | AI agent configuration | OpenCode config in stash; session tool used; model/prompt logs partial |
| PHPUnit: https://phpunit.de/documentation.html | Test framework reference | 2 passed, 2 assertions verified; depth insufficient |
| Local Boost/MCP artifacts | C4 investigation | Stashes `885a921`/`899a928`, configs/skills inspected; clean-clone MCP check pending |

**Provenance statement.** Quantitative and code claims were checked against the local repository/database/outputs on 20 December 2026. `[VERIFY / PENDING]` marks limitations, not completed results. Screenshot placeholders identify exact evidence to capture; submitted captures must match the final release.
