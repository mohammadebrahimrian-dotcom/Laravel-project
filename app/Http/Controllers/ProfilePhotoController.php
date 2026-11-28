<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfilePhotoController extends Controller
{
    public function show(Request $request): BinaryFileResponse
    {
        $path = $request->user()->profile_photo_path;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:min_width=128,min_height=128,max_width=8000,max_height=8000',
            ],
        ]);

        $user = $request->user();
        $previousPath = $user->profile_photo_path;
        $newPath = $validated['photo']->store('profile-photos', 'local');

        if ($newPath === false) {
            abort(503, 'Profile photo storage is temporarily unavailable.');
        }

        try {
            $user->forceFill(['profile_photo_path' => $newPath])->save();
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newPath);

            throw $exception;
        }

        if ($previousPath && $previousPath !== $newPath) {
            Storage::disk('local')->delete($previousPath);
        }

        return back()->with('success', __('ui.profile_photo_updated'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        $path = $user->profile_photo_path;

        $user->forceFill(['profile_photo_path' => null])->save();

        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return back()->with('success', __('ui.profile_photo_removed'));
    }
}
