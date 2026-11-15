<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Simcard;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SimcardController extends Controller
{
    public function index(Request $request)
    {
        $simcards = TableQuery::paginate(
            Simcard::query()->with('customer'),
            $request,
            ['number', 'type', 'status'],
            ['type' => ['Prepaid', 'Postpaid'], 'status' => ['Active', 'Inactive']],
            'id',
            ['id', 'number', 'type', 'status', 'created_at'],
        );

        return view('simcards.index', compact('simcards'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('simcards.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'number' => ['required', 'string', 'max:30', 'unique:simcards,number'],
            'type' => ['required', Rule::in(['Prepaid', 'Postpaid'])],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);
        Simcard::create($validated);

        return redirect()->route('simcards.index')->with('success', 'SIM card created successfully.');
    }

    public function show(Simcard $simcard)
    {
        $simcard->load('customer');

        return view('simcards.show', compact('simcard'));
    }

    public function edit(Simcard $simcard)
    {
        $customers = Customer::orderBy('name')->get();

        return view('simcards.edit', compact('simcard', 'customers'));
    }

    public function update(Request $request, Simcard $simcard)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'number' => ['required', 'string', 'max:30', Rule::unique('simcards', 'number')->ignore($simcard->id)],
            'type' => ['required', Rule::in(['Prepaid', 'Postpaid'])],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);
        $simcard->update($validated);

        return redirect()->route('simcards.index')->with('success', 'SIM card updated successfully.');
    }

    public function destroy(Simcard $simcard)
    {
        $simcard->delete();

        return redirect()->route('simcards.index')->with('success', 'SIM card deleted successfully.');
    }
}
