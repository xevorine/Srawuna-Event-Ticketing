<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // If user exists, update their google_id and avatar if they don't have one
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $user->avatar ?? $googleUser->getAvatar(),
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => null, // Password can be null for OAuth users
                ]);

                // Assign default role participant
                $participantRole = \App\Models\Role::where('name', 'participant')->first();
                if ($participantRole) {
                    $user->roles()->attach($participantRole);
                }
            }

            Auth::login($user);

            // Redirect based on role
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('organizer')) {
                return redirect()->route('organizer.dashboard');
            }

            return redirect()->route('home'); // Default to home for participants
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors(['email' => 'Failed to login with Google. Please try again.']);
        }
    }
}
