<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AWCC Registration</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f3f6fa;display:grid;place-items:center;min-height:100vh;margin:0}
        main{background:#fff;padding:2rem;border-radius:12px;width:min(90%,400px);box-shadow:0 8px 30px #152b4618}
        label{display:block;margin:1rem 0 .4rem}input{box-sizing:border-box;width:100%;padding:.75rem;border:1px solid #ccd4df;border-radius:6px}
        button{margin-top:1.2rem;width:100%;padding:.8rem;background:#174ea6;color:#fff;border:0;border-radius:6px;cursor:pointer}.error{color:#b42318}
    </style>
</head>
<body>
<main>
    <h1>Create an AWCC account</h1>
    @if ($errors->any())<div class="error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
        <label for="phone">Phone (optional)</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="new-password">
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        <button type="submit">Register</button>
    </form>
    <p>Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</main>
</body>
</html>
