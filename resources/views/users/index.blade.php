<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AWCC Users</title>
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
</head>
<body>
<nav class="navbar"><h2>AWCC Management</h2><div>
    <a href="{{ route('manage.dashboard') }}">Dashboard</a>
    <a href="{{ route('users.index') }}">Users</a>
    <a href="{{ route('customers.index') }}">Customers</a>
</div></nav>
<main class="container">
    <div class="page-heading"><div><h1>Users Management</h1><p class="muted">Manage account roles and access.</p></div>
        <a class="btn btn-primary" href="{{ route('users.create') }}">Add User</a></div>
    @if (session('success'))<p class="card">{{ session('success') }}</p>@endif
    <div class="card">
        @include('partials.table-tools', ['filters' => ['role' => ['Admin', 'Employee', 'Customer'], 'status' => ['Active', 'Inactive']], 'sorts' => ['id' => 'ID', 'name' => 'Name', 'email' => 'Email', 'role' => 'Role', 'status' => 'Status', 'created_at' => 'Created']])
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td><td>{{ $user->name }}</td><td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td><td>{{ $user->role }}</td><td>{{ $user->status }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('users.show', $user) }}">View</a>
                        <a class="btn btn-warning" href="{{ route('users.edit', $user) }}">Edit</a>
                        @unless ($user->is(auth()->user()))
                            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this user?')">Delete</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="table-pagination">{{ $users->links() }}</div>
    </div>
</main>
</body>
</html>
