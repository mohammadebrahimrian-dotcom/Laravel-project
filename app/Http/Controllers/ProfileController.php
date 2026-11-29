<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $customer = $user->customer;
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
                Rule::when(
                    $customer !== null && $request->input('email') !== $customer->email,
                    Rule::unique('customers', 'email')->ignore($customer?->id),
                ),
            ],
            'phone' => [
                'required',
                'string',
                'max:30',
                Rule::when(
                    $customer !== null && $request->input('phone') !== $customer->phone,
                    Rule::unique('customers', 'phone')->ignore($customer?->id),
                ),
            ],
        ]);

        DB::transaction(function () use ($user, $customer, $validated): void {
            $user->update($validated);
            $customer?->update($validated);
        });

        return back()->with('success', __('ui.profile_updated'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update(['password' => $validated['password']]);

        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }
        $request->session()->regenerate();

        return back()->with('success', __('ui.password_updated'));
    }
}
