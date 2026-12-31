<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — OSV Apex Endeavour CMMS</title>
    <link rel="stylesheet" href="/css/theme.css">
</head>
<body class="cmms-auth-body">
    <main class="cmms-auth-card">
        <h1>Create CMMS Account</h1>
        <p>New self-registered accounts start with <strong>Viewer</strong> access.</p>

        @if ($errors->any())
            <div role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <label for="name">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>

            <label for="password">Password (min 8 chars)</label>
            <input id="password" name="password" type="password" required>

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required>

            <button type="submit">Sign Up</button>
        </form>

        <p>Already registered? <a href="{{ route('login') }}">Back to Login</a></p>
    </main>
</body>
</html>
