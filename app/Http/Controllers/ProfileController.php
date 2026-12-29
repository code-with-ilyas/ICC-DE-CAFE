<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $recentActivities = ActivityLog::where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('profile.edit', [
            'user' => $user,
            'recentActivities' => $recentActivities,
        ]);
    }

    /**
     * Update the user's profile information and optional profile photo.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $old = ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone, 'avatar' => $user->avatar];

        $validated = $request->validated();
        unset($validated['avatar'], $validated['remove_avatar']);
        $user->fill($validated);

        if ($request->boolean('remove_avatar') && ! empty($user->avatar)) {
            if (str_starts_with($user->avatar, 'uploads/avatars/') && file_exists(public_path($user->avatar))) {
                @unlink(public_path($user->avatar));
            }
            $user->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            $dir = public_path('uploads/avatars');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            if (! empty($user->avatar) && str_starts_with($user->avatar, 'uploads/avatars/') && file_exists(public_path($user->avatar))) {
                @unlink(public_path($user->avatar));
            }
            $file = $request->file('avatar');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $user->avatar = 'uploads/avatars/' . $filename;
        }

        if ($user->isDirty('email') && ! $user->isStaff()) {
            $user->email_verified_at = null;
        }

        $user->save();

        ActivityLog::record(
            'profile',
            'updated',
            "Updated profile details for {$user->name} ({$user->email})",
            $user,
            $old,
            ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone, 'avatar' => $user->avatar]
        );

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if (! empty($user->avatar) && str_starts_with($user->avatar, 'uploads/avatars/') && file_exists(public_path($user->avatar))) {
            @unlink(public_path($user->avatar));
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
