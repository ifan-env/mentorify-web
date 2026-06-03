<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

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

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function showTutorProfile(Request $request): View
    {
        $user = $request->user()->load('tutorProfile');

        // Fetch review statistics
        $reviewStats = \Illuminate\Support\Facades\DB::table('reviews')
            ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('schedules.tutor_id', $user->id)
            ->select(\Illuminate\Support\Facades\DB::raw('count(reviews.id) as review_count, avg(reviews.rating) as average_rating'))
            ->first();

        $rating = $reviewStats->average_rating ?? 0;
        $reviewCount = $reviewStats->review_count ?? 0;

        return view('tutor.profile-tutor', [
            'user' => $user,
            'tutorProfile' => $user->tutorProfile,
            'rating' => $rating,
            'reviewCount' => $reviewCount,
        ]);
    }

    public function editTutorSettings(Request $request): View
    {
        $user = $request->user()->load('tutorProfile');

        return view('tutor.settings', [
            'user' => $user,
            'tutorProfile' => $user->tutorProfile,
        ]);
    }

    public function updateTutorSettings(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'price_per_session' => ['nullable', 'numeric', 'min:0'],
            'education' => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        $user->fill($request->only(['name', 'email', 'phone', 'address']));

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;

            // Hapus juga avatar lama dari tutor_profiles
            $oldAvatar = $user->tutorProfile?->avatar;
            if ($oldAvatar && $oldAvatar !== $user->getOriginal('avatar')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldAvatar);
            }
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $user->tutorProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $request->only(['bio', 'price_per_session', 'education', 'experience'])
        );

        return Redirect::route('tutor.profile')->with('status', 'profile-updated');
    }
}
