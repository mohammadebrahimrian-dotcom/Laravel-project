
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details | AWCC</title>
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
</head>
<body>
<nav class="navbar">
    <h2>AWCC Management</h2>
    <div>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('simcards.index') }}">SIM Cards</a>
        <a href="{{ route('billing.index') }}">Billing</a>
    </div>
</nav>

<main class="container">
    <h1>Customer Details</h1>
    <p class="muted">Information for the selected customer.</p>

    <div class="card">
        <div class="details">
            <div class="detail-item"><strong>Customer ID</strong>{{ $customer['id'] }}</div>
            <div class="detail-item"><strong>Full Name</strong>{{ $customer['name'] }}</div>
            <div class="detail-item"><strong>Phone Number</strong>{{ $customer['phone'] }}</div>
            <div class="detail-item"><strong>Email Address</strong>{{ $customer['email'] }}</div>
        </div>

        <br>
        <h3>Linked account</h3>
        <p>{{ $customer->user?->email ?? 'No AWCC user account linked' }}</p>
        <h3>SIM cards</h3>
        <ul>@forelse ($customer->simcards as $simcard)<li>{{ $simcard->number }} — {{ $simcard->type }} ({{ $simcard->status }})</li>@empty<li>No SIM cards linked.</li>@endforelse</ul>
        <h3>Billing records</h3>
        <ul>@forelse ($customer->billings as $bill)<li>{{ number_format((float) $bill->amount, 2) }} AFN — {{ $bill->status }}</li>@empty<li>No billing records linked.</li>@endforelse</ul>
        <h3>Subscribed services</h3>
        <ul>@forelse ($customer->services as $service)<li>{{ $service->name }}</li>@empty<li>No services subscribed.</li>@endforelse</ul>
        <br>
        <a class="btn btn-warning" href="{{ route('customers.edit', $customer['id']) }}">Edit Customer</a>
        <a class="btn btn-secondary" href="{{ route('customers.index') }}">Back to Customers</a>
    </div>
</main>

<footer class="footer">AWCC Customer Management System</footer>
</body>
</html>
