
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM Cards | AWCC</title>
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
</head>
<body>
<nav class="navbar">
    <h2>AWCC Management</h2>
    <div>
        <a href="{{ url('/simcards') }}">Website</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('simcards.index') }}">SIM Cards</a>
        <a href="{{ route('billing.index') }}">Billing</a>
    </div>
</nav>

<main class="container">
    <div class="page-heading">
        <div>
            <h1>SIM Cards</h1>
            <p class="muted">View and manage SIM card records.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('simcards.create') }}">+ Add SIM Card</a>
    </div>

    <div class="card">
        @include('partials.table-tools', ['filters' => ['type' => ['Prepaid', 'Postpaid'], 'status' => ['Active', 'Inactive']], 'sorts' => ['id' => 'ID', 'number' => 'Number', 'type' => 'Type', 'status' => 'Status', 'created_at' => 'Created']])
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Phone Number</th><th>Customer</th><th>Type</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($simcards as $simcard)
                    <tr>
                        <td>{{ $simcard['id'] }}</td>
                        <td>{{ $simcard['number'] }}</td>
                        <td>{{ $simcard->customer?->name ?? '—' }}</td>
                        <td>{{ $simcard['type'] }}</td>
                        <td><span class="badge">{{ $simcard['status'] }}</span></td>
                        <td>
                            <a class="btn btn-primary" href="{{ route('simcards.show', $simcard['id']) }}">View</a>
                            <a class="btn btn-warning" href="{{ route('simcards.edit', $simcard['id']) }}">Edit</a>
                            
<form action="{{ route('simcards.destroy', $simcard['id']) }}"
      method="POST"
      style="display: inline;">

    @csrf
    @method('DELETE')

    <button class="btn btn-danger"
            type="submit"
            onclick="return confirm('Are you sure you want to delete this SIM card?')">
        Delete
    </button>
</form>

                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No SIM cards found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="table-pagination">{{ $simcards->links() }}</div>
    </div>
</main>

<footer class="footer">AWCC SIM Card Management System</footer>
</body>
</html>
