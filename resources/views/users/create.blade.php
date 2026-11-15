<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create User</title><link rel="stylesheet" href="{{ asset('css/crud.css') }}"></head>
<body>
<nav class="navbar"><h2>AWCC Management</h2><div><a href="{{ route('manage.dashboard') }}">Dashboard</a><a href="{{ route('users.index') }}">Users</a></div></nav>
<main class="container">
    <h1>Create User</h1>
    <div class="card">
        @if ($errors->any())<ul>@foreach ($errors->all() as $error)<li class="text-danger">{{ $error }}</li>@endforeach</ul>@endif
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="form-group"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required></div>
            <div class="form-group"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div>
            <div class="form-group"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div>
            <div class="form-group"><label for="role">Role</label><select id="role" name="role" required>@foreach (['Admin', 'Employee', 'Customer'] as $role)<option value="{{ $role }}" @selected(old('role', 'Customer') === $role)>{{ $role }}</option>@endforeach</select></div>
            <div class="form-group"><label for="status">Status</label><select id="status" name="status" required>@foreach (['Active', 'Inactive'] as $status)<option value="{{ $status }}" @selected(old('status', 'Active') === $status)>{{ $status }}</option>@endforeach</select></div>
            <div class="form-group"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" required autocomplete="new-password"></div>
            <div class="form-group"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
            <button class="btn btn-success" type="submit">Save user</button>
            <a class="btn btn-secondary" href="{{ route('users.index') }}">Cancel</a>
        </form>
    </div>
</main>
</body>
</html>
