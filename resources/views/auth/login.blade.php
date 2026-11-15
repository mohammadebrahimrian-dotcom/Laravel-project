<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AWCC Login</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f3f6fa;display:grid;place-items:center;min-height:100vh;margin:0}
        main{background:#fff;padding:2rem;border-radius:12px;width:min(90%,400px);box-shadow:0 8px 30px #152b4618}
        label{display:block;margin:1rem 0 .4rem}input{box-sizing:border-box;width:100%;padding:.75rem;border:1px solid #ccd4df;border-radius:6px}
        button{margin-top:1.2rem;width:100%;padding:.8rem;background:#174ea6;color:#fff;border:0;border-radius:6px;cursor:pointer}
        .error{color:#b42318}.success{color:#067647}
    </style>
</head>
<body>
<main>
    <h1>AWCC sign in</h1>
    @if (session('success'))<p class="success">{{ session('success') }}</p>@endif
    @if ($errors->any())<div class="error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
        <label><input type="checkbox" name="remember" value="1" style="width:auto"> Remember me</label>
        <button type="submit">Sign in</button>
    </form>
    <p>Need an account? <a href="{{ route('register') }}">Register</a></p>
</main>
</body>
</html>
