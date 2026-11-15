<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use App\Support\TableQuery;
use Illuminate\Http\Request;

class FeaturesController extends Controller
{
    public function index(Request $request)
    {
        $features = TableQuery::paginate(
            Feature::query(),
            $request,
            ['title', 'description'],
            [],
            'id',
            ['id', 'title', 'created_at'],
        );

        return view('features.index', compact('features'));
    }

    public function create()
    {
        return view('features.create');
    }

    public function store(Request $request)
    {
        Feature::create($this->validated($request));

        return redirect()->route('features.index')->with('success', 'Feature created successfully.');
    }

    public function show(Feature $feature)
    {
        return view('features.show', compact('feature'));
    }

    public function edit(Feature $feature)
    {
        return view('features.edit', compact('feature'));
    }

    public function update(Request $request, Feature $feature)
    {
        $feature->update($this->validated($request));

        return redirect()->route('features.index')->with('success', 'Feature updated successfully.');
    }

    public function destroy(Feature $feature)
    {
        $feature->delete();

        return redirect()->route('features.index')->with('success', 'Feature deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'points' => ['required', 'string', 'max:3000'],
        ]);
        $validated['points'] = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $validated['points']) ?: []),
            static fn (string $point): bool => $point !== '',
        ));

        return $validated;
    }
}
