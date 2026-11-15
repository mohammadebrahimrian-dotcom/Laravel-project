<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AWCC Management Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
    <style>
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px}
        .stat{background:#fff;border-radius:9px;padding:18px;box-shadow:0 3px 14px #14284614}
        .stat strong{display:block;color:#073b74;font-size:1.55rem}
        .chart-row{display:grid;grid-template-columns:55px 1fr 40px;gap:12px;align-items:center;margin:12px 0}
        .chart-track{height:18px;background:#edf3fa;border-radius:9px;overflow:hidden}
        .chart-bar{height:100%;background:#0879d9;border-radius:9px}
        .actions{display:flex;gap:8px;flex-wrap:wrap;margin:20px 0}
    </style>
</head>
<body>
<nav class="navbar">
    <h2>AWCC Management</h2>
    <div>
        <a href="{{ route('manage.dashboard') }}">Dashboard</a>
        <a href="#reports">Reports</a>
        <a href="{{ route('customers.index') }}">Customers</a>
        <a href="{{ route('simcards.index') }}">SIM cards</a>
        <a href="{{ route('billing.index') }}">Billing</a>
        <a href="{{ route('features.index') }}">Features</a>
        <a href="{{ route('services.index') }}">Services</a>
        <a href="{{ route('contact-messages.index') }}">Messages</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}">Users</a>
        @endif
    </div>
</nav>
<main class="container">
    <h1>AWCC Dashboard</h1>
    @if (session('success'))<p class="card">{{ session('success') }}</p>@endif
    <section class="stats" aria-label="Dashboard statistics">
        <div class="stat">Customers<strong>{{ $statistics['customers'] }}</strong></div>
        <div class="stat">SIM cards<strong>{{ $statistics['simcards'] }}</strong></div>
        <div class="stat">Pending bills<strong>{{ $statistics['pending_bills'] }}</strong></div>
        <div class="stat">Paid revenue<strong>{{ number_format($statistics['revenue'], 2) }} AFN</strong></div>
        <div class="stat">Services<strong>{{ $statistics['services'] }}</strong></div>
        <div class="stat">New messages<strong>{{ $statistics['new_messages'] }}</strong></div>
        @if (auth()->user()->isAdmin())<div class="stat">Accounts<strong>{{ $statistics['users'] }}</strong></div>@endif
    </section>

    <h2 id="reports">Reports</h2>
    <div class="actions">
        <a class="btn btn-primary" href="{{ route('manage.reports.export', 'xlsx') }}">Download Excel (.xlsx)</a>
        <a class="btn btn-secondary" href="{{ route('manage.reports.export', 'csv') }}">Export CSV</a>
        <a class="btn btn-secondary" href="{{ route('manage.reports.export', 'pdf') }}">Download PDF report</a>
    </div>

    <section class="card">
        <h3>Billing activity — last six months</h3>
        @foreach ($monthlyBills as $month)
            <div class="chart-row">
                <span>{{ $month['label'] }}</span>
                <div class="chart-track" role="img" aria-label="{{ $month['total'] }} bills">
                    <div class="chart-bar" style="width: {{ ($month['total'] / $maxMonthlyBills) * 100 }}%"></div>
                </div>
                <span>{{ $month['total'] }}</span>
            </div>
        @endforeach
    </section>

    <section class="card">
        <h3>Recent bills</h3>
        <table>
            <thead><tr><th>ID</th><th>Customer</th><th>Amount</th><th>Status</th><th>Due</th></tr></thead>
            <tbody>
            @forelse ($recentBills as $bill)
                <tr>
                    <td>{{ $bill->id }}</td><td>{{ $bill->customer_name }}</td>
                    <td>{{ number_format((float) $bill->amount, 2) }} AFN</td><td>{{ $bill->status }}</td>
                    <td>{{ $bill->due_date?->format('Y-m-d') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No billing records yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
