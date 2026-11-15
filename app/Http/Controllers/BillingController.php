<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Customer;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $bills = TableQuery::paginate(
            Billing::query()->with('customer'),
            $request,
            ['customer_name', 'status'],
            ['status' => ['Paid', 'Pending']],
            'id',
            ['id', 'customer_name', 'amount', 'status', 'due_date', 'created_at'],
        );

        return view('billing.index', compact('bills'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('billing.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'status' => ['required', Rule::in(['Paid', 'Pending'])],
            'due_date' => ['nullable', 'date'],
        ]);
        $customer = Customer::findOrFail($validated['customer_id']);
        Billing::create([
            ...$validated,
            'customer_name' => $customer->name,
        ]);

        return redirect()->route('billing.index')->with('success', 'Bill created successfully.');
    }

    public function show(Billing $billing)
    {
        $billing->load('customer');

        return view('billing.show', ['bill' => $billing]);
    }

    public function edit(Billing $billing)
    {
        $customers = Customer::orderBy('name')->get();

        return view('billing.edit', ['bill' => $billing, 'customers' => $customers]);
    }

    public function update(Request $request, Billing $billing)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'status' => ['required', Rule::in(['Paid', 'Pending'])],
            'due_date' => ['nullable', 'date'],
        ]);
        $customer = Customer::findOrFail($validated['customer_id']);
        $billing->update([
            ...$validated,
            'customer_name' => $customer->name,
            'notified_at' => null,
        ]);

        return redirect()->route('billing.index')->with('success', 'Bill updated successfully.');
    }

    public function destroy(Billing $billing)
    {
        $billing->delete();

        return redirect()->route('billing.index')->with('success', 'Bill deleted successfully.');
    }
}
