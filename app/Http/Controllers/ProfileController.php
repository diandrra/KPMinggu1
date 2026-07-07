<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the logged-in user's profile page.
     */
    public function show()
    {
        if (!session()->has('logged_in')) {
            return redirect('/login');
        }

        $user = User::where('username', session('username'))->first();

        return view('profile', compact('user'));
    }

    /**
     * Handle the profile photo upload.
     */
    public function updatePhoto(Request $request)
    {
        if (!session()->has('logged_in')) {
            return redirect('/login');
        }

        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);

        $user = User::where('username', session('username'))->first();

        // Delete the old photo file first, if there was one
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update([
            'photo' => $path,
        ]);

        return redirect('/profile')->with('success', 'Profile photo updated successfully.');
    }

    /**
     * Remove the profile photo (revert to default icon).
     */
    public function deletePhoto()
    {
        if (!session()->has('logged_in')) {
            return redirect('/login');
        }

        $user = User::where('username', session('username'))->first();

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);

            $user->update([
                'photo' => null,
            ]);
        }

        return redirect('/profile')->with('success', 'Profile photo removed.');
    }

    /**
     * Handle the change password form submission.
     */
    public function updatePassword(Request $request)
    {
        if (!session()->has('logged_in')) {
            return redirect('/login');
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|confirmed',
        ], [
            'password.confirmed' => 'New password and confirmation do not match.',
        ]);

        $user = User::where('username', session('username'))->first();

        // Verify the current password is correct before allowing the change
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect('/profile')->with('success', 'Password updated successfully.');
    }
}