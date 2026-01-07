<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Exception;

/**
 * OAuth Controller
 * Handles social authentication with Google and Facebook
 */
class OAuthController extends Controller
{
    /**
     * Redirect to OAuth provider (Google or Facebook)
     *
     * @param string $provider (google or facebook)
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirectToProvider(string $provider)
    {
        // Validate provider
        if (!in_array($provider, ['google', 'facebook'])) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Invalid OAuth provider.']);
        }

        try {
            return Socialite::driver($provider)->redirect();
        } catch (Exception $e) {
            return redirect()->route('login')
                ->withErrors(['error' => 'OAuth redirect failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Handle OAuth callback from provider
     *
     * @param string $provider
     * @return RedirectResponse
     */
    public function handleProviderCallback(string $provider): RedirectResponse
    {
        try {
            // Get user data from OAuth provider
            $socialUser = Socialite::driver($provider)->user();

            // Find or create user
            $user = $this->findOrCreateUser($socialUser, $provider);

            // Log the user in
            Auth::login($user, true);

            return redirect()->route('dashboard')
                ->with('success', 'Welcome, ' . $user->name . '! You are logged in via ' . ucfirst($provider) . '.');

        } catch (Exception $e) {
            return redirect()->route('login')
                ->withErrors(['error' => 'OAuth authentication failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Find or create user from OAuth provider data
     *
     * @param mixed $socialUser
     * @param string $provider
     * @return User
     */
    private function findOrCreateUser($socialUser, string $provider): User
    {
        $providerIdField = $provider . '_id'; // google_id or facebook_id

        // Check if user exists with this provider ID
        $user = User::where($providerIdField, $socialUser->getId())->first();

        if ($user) {
            // Update avatar if changed
            if ($socialUser->getAvatar() && $user->avatar !== $socialUser->getAvatar()) {
                $user->avatar = $socialUser->getAvatar();
                $user->save();
            }
            return $user;
        }

        // Check if user exists with this email
        $user = User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // Link OAuth account to existing user
            $user->update([
                $providerIdField => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar() ?? $user->avatar,
                'is_verified' => true, // OAuth users are pre-verified
            ]);
            return $user;
        }

        // Create new user
        return User::create([
            'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
            'email' => $socialUser->getEmail(),
            $providerIdField => $socialUser->getId(),
            'avatar' => $socialUser->getAvatar(),
            'is_verified' => true, // OAuth users are pre-verified
            'email_verified_at' => now(),
            'password' => Hash::make(Str::random(24)), // Random password for OAuth users
        ]);
    }

    /**
     * Link OAuth account to existing logged-in user
     *
     * @param string $provider
     * @return RedirectResponse
     */
    public function linkAccount(string $provider): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Please login first to link your account.']);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
            $user = Auth::user();
            $providerIdField = $provider . '_id';

            // Check if this OAuth account is already linked to another user
            $existingUser = User::where($providerIdField, $socialUser->getId())
                ->where('id', '!=', $user->id)
                ->first();

            if ($existingUser) {
                return back()->withErrors([
                    'error' => 'This ' . ucfirst($provider) . ' account is already linked to another user.'
                ]);
            }

            // Link account
            $user->update([
                $providerIdField => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar() ?? $user->avatar,
            ]);

            return back()->with('success', ucfirst($provider) . ' account linked successfully!');

        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Failed to link account: ' . $e->getMessage()]);
        }
    }

    /**
     * Unlink OAuth account from user
     *
     * @param string $provider
     * @return RedirectResponse
     */
    public function unlinkAccount(string $provider): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $providerIdField = $provider . '_id';

        // Check if user has password (prevent locking themselves out)
        if (!$user->password && !$user->google_id && !$user->facebook_id) {
            return back()->withErrors([
                'error' => 'Cannot unlink. You must have at least one login method (password or another OAuth provider).'
            ]);
        }

        $user->update([
            $providerIdField => null,
        ]);

        return back()->with('success', ucfirst($provider) . ' account unlinked successfully!');
    }
}
