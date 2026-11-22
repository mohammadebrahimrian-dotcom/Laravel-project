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
        $dates = $request->validate([
            'due_from' => ['nullable', 'date'],
            'due_to' => [
                'nullable',
                'date',
                Rule::when($request->filled('due_from'), ['after_or_equal:due_from']),
            ],
        ]);
        $query = Billing::query()->with('customer');

        if (isset($dates['due_from'])) {
            $query->whereDate('due_date', '>=', $dates['due_from']);
        }
        if (isset($dates['due_to'])) {
            $query->whereDate('due_date', '<=', $dates['due_to']);
        }

        $bills = TableQuery::paginate(
            $query,
            $request,
            ['customer_name', 'status'],
            ['status' => Billing::STATUSES],
            'id',
            ['id', 'customer_name', 'amount', 'status', 'due_date', 'created_at'],
        );

        return view('billing.index', compact('bills'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('billing.create', [
            'customers' => $customers,
            'statuses' => Billing::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedBillingData($request);
        $customer = Customer::findOrFail($validated['customer_id']);
        Billing::create([
            ...$validated,
            'customer_name' => $customer->name,
        ]);

        return redirect()->route('billing.index')->with('success', __('ui.billing_created'));
    }

    public function show(Billing $billing)
    {
        $billing->load('customer');

        return view('billing.show', ['bill' => $billing]);
    }

    public function edit(Billing $billing)
    {
        $customers = Customer::orderBy('name')->get();

        return view('billing.edit', [
            'bill' => $billing,
            'customers' => $customers,
            'statuses' => Billing::STATUSES,
        ]);
    }

    public function update(Request $request, Billing $billing)
    {
        $validated = $this->validatedBillingData($request);
        if ($billing->status === Billing::STATUS_PAID) {
            $validated['status'] = Billing::STATUS_PAID;
        }

        $customer = Customer::findOrFail($validated['customer_id']);
        $billing->update([
            ...$validated,
            'customer_name' => $customer->name,
            'notified_at' => null,
        ]);

        return redirect()->route('billing.index')->with('success', __('ui.billing_updated'));
    }

    public function destroy(Billing $billing)
    {
        $billing->delete();

        return redirect()->route('billing.index')->with('success', __('ui.billing_deleted'));
    }

    private function validatedBillingData(Request $request): array
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'status' => ['required', Rule::in(Billing::STATUSES)],
            'due_date' => ['nullable', 'date'],
        ]);

        $validated['status'] = Billing::resolveStatus(
            $validated['status'],
            $validated['due_date'] ?? null,
        );

        return $validated;
    }
}
