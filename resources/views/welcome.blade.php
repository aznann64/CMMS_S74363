<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('cmms.vessel_name', 'OSV Apex Endeavour') }} — Ship CMMS</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @fonts
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ file_exists(public_path('css/theme.css')) ? filemtime(public_path('css/theme.css')) : '1' }}">
        @endif
    </head>
    <body>
        <a href="#main-content" class="skip-link">Skip to main content</a>

        <div class="landing-shell">
            <header class="landing-nav">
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

                @if (Route::has('login'))
                    <nav class="form-row" aria-label="Account">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-secondary btn-sm">Register</a>
                            @endif
                        @endauth
                    </nav>
                @else
                    <nav class="form-row" aria-label="Application">
                        <a href="{{ route('cmms.index') }}" class="btn btn-primary btn-sm">Open Console</a>
                    </nav>
                @endif
            </header>

            <main class="landing-main" id="main-content" tabindex="-1">
                <div class="landing-hero">
                    <span class="eyebrow">Engineering Heritage · Ship CMMS</span>
                    <h1>Planned maintenance, held to an engineering standard.</h1>
                    <p>
                        A rugged, clear operations console for vessel assets, maintenance plans, work orders,
                        spare parts, and audit history — built for the engine room and the bridge alike.
                    </p>

                    <div class="landing-actions">
                        <a href="{{ route('cmms.index') }}" class="btn btn-primary">Enter Operations Console</a>
                        @if (Route::has('login'))
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-secondary">Sign In</a>
                            @endguest
                        @endif
                    </div>

                    <div class="landing-stats" aria-label="System highlights">
                        <div class="landing-stat">
                            <strong>Calendar / Hours / Dual</strong>
                            <span>Maintenance Triggers</span>
                        </div>
                        <div class="landing-stat">
                            <strong>Role Controlled</strong>
                            <span>Chief · Technician · Viewer</span>
                        </div>
                        <div class="landing-stat">
                            <strong>Auditable</strong>
                            <span>Work Orders &amp; Stock Movement</span>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="landing-footer">
                OSV Apex Endeavour · Ship CMMS · v{{ app()->version() }}
            </footer>
        </div>
    </body>
</html>
