<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Simcard;
use App\Services\PackageLifecycleService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class SimcardPackageController extends Controller
{
    public function store(
        Request $request,
        Simcard $simcard,
        PackageLifecycleService $lifecycle,
    ): RedirectResponse {
        abort_unless(Schema::hasTable('service_simcard'), 503, 'SIM package migrations are not applied.');

        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'activated_at' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after:activated_at'],
            'auto_renew' => ['sometimes', 'boolean'],
        ]);

        try {
            $lifecycle->activate(
                $simcard,
                Service::query()->findOrFail($validated['service_id']),
                Carbon::parse($validated['activated_at']),
                isset($validated['expires_at']) ? Carbon::parse($validated['expires_at']) : null,
                (bool) ($validated['auto_renew'] ?? false),
                $request->user(),
            );
        } catch (DomainException $exception) {
            return back()->withErrors(['package' => $exception->getMessage()])->withInput();
        }

        return redirect()
            ->route('simcards.show', $simcard)
            ->with('success', 'Package activated without charging or claiming payment.');
    }
}
