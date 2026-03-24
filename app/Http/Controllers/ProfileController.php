<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Display the user's profile edit page with additional fields.
     */
    public function profileEdit(Request $request): Response
    {
        return Inertia::render('ProfileEdit', [
            'user' => $request->user(),
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Display the user's profile dashboard.
     */
    public function profileDashboard(Request $request): Response
    {
        return Inertia::render('ProfileDashboard', [
            'user' => $request->user(),
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            \Log::info('Profile photo upload detected', [
                'file' => $request->file('profile_photo')->getClientOriginalName(),
                'size' => $request->file('profile_photo')->getSize(),
            ]);

            // Delete old photo if exists
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Store new photo
            $file = $request->file('profile_photo');
            $path = $file->store('profile-photos', 'public');

            \Log::info('Profile photo stored', ['path' => $path]);

            $user->profile_photo_path = $path;
        } else {
            \Log::info('No profile photo detected in request', [
                'all_data' => $request->all(),
                'files' => $request->files->all(),
            ]);
        }

        // Fill other fields (NOT including profile_photo_path as it's set above)
        $user->fill($request->validated());

        // Only update email_verified_at if email changed
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        \Log::info('Profile updated', [
            'user_id' => $user->id,
            'profile_photo_path' => $user->profile_photo_path,
        ]);

        return Redirect::route('profile.dashboard')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
