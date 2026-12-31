<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — OSV Apex Endeavour CMMS</title>
    <link rel="stylesheet" href="/css/theme.css">
</head>
<body class="cmms-auth-body">
    <main class="cmms-auth-card">
        <h1>Ship CMMS Login</h1>
        <p>OSV Apex Endeavour (S74363)</p>

        @if (session('status'))
            <div role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>

            <label>
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>

            <button type="submit">Sign In</button>
        </form>

        <p>No account yet? <a href="{{ route('register') }}">Sign Up (Viewer role)</a></p>
        <p><small>Demo accounts: chief@seriilmu.local, tech@seriilmu.local, viewer@seriilmu.local (DemoPass123!)</small></p>
    </main>
</body>
</html>
