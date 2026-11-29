<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function publicIndex()
    {
        $customers = Customer::query()
            ->select(['id', 'name', 'phone'])
            ->orderBy('id')
            ->paginate(10);

        return view('customers', compact('customers'));
    }

    public function index(Request $request)
    {
        $customers = TableQuery::paginate(
            Customer::query()->withCount(['simcards', 'billings']),
            $request,
            ['name', 'phone', 'email'],
            [],
            'id',
            ['id', 'name', 'phone', 'email', 'created_at'],
        );

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $services = Service::orderBy('name')->get();
        $users = User::query()
            ->where('role', 'Customer')
            ->whereDoesntHave('customer')
            ->orderBy('name')
            ->get();

        return view('customers.create', compact('services', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', Rule::unique('customers', 'phone')],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('customers', 'email')],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'Customer'),
                'unique:customers,user_id',
            ],
            'service_ids' => ['sometimes', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
        ]);
        $serviceIds = $validated['service_ids'] ?? [];
        unset($validated['service_ids']);

        DB::transaction(function () use ($validated, $serviceIds): void {
            $customer = Customer::create($validated);
            $customer->services()->sync($serviceIds);
        });

        return redirect()->route('customers.index')->with('success', __('ui.customer_created'));
    }

    public function show(Customer $customer)
    {
        $customer->load(['user', 'simcards', 'billings', 'services']);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $services = Service::orderBy('name')->get();
        $users = User::query()
            ->where('role', 'Customer')
            ->where(function ($query) use ($customer): void {
                $query->whereDoesntHave('customer')
                    ->orWhere('id', $customer->user_id);
            })
            ->orderBy('name')
            ->get();
        $selectedServices = $customer->services()->pluck('services.id')->all();

        return view('customers.edit', compact('customer', 'services', 'users', 'selectedServices'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:30',
                Rule::when(
                    $request->input('phone') !== $customer->phone,
                    Rule::unique('customers', 'phone')->ignore($customer->id),
                ),
            ],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::when(
                    $request->input('email') !== $customer->email,
                    Rule::unique('customers', 'email')->ignore($customer->id),
                ),
            ],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'Customer'),
                'unique:customers,user_id,'.$customer->id,
            ],
            'service_ids' => ['sometimes', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
        ]);
        $serviceIds = $validated['service_ids'] ?? [];
        unset($validated['service_ids']);

        DB::transaction(function () use ($customer, $validated, $serviceIds): void {
            $customer->update($validated);
            $customer->services()->sync($serviceIds);
        });

        return redirect()->route('customers.index')->with('success', __('ui.customer_updated'));
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', __('ui.customer_deleted'));
    }
}
