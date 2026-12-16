<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ResolveGoogleUser;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class GoogleAuthController extends Controller
{
    public const ERROR_SESSION_KEY = 'google_error';

    public static function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }

    public function redirect(): Response
    {
        if (! self::isConfigured()) {
            return $this->failure(__('Google sign-in is not available right now. Please use your email instead.'));
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request, ResolveGoogleUser $resolveGoogleUser): Response
    {
        if (! self::isConfigured() || $request->has('error')) {
            return $this->failure(__('Google sign-in was cancelled. You can try again or use your email.'));
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            report($exception);

            return $this->failure(__('We could not sign you in with Google. Please try again or use your email.'));
        }

        if (blank($googleUser->getEmail()) || ! $this->isEmailVerified($googleUser)) {
            return $this->failure(__('Your Google email is not verified, so we could not sign you in.'));
        }

        return $this->signIn($request, $resolveGoogleUser->resolve($googleUser));
    }

    private function signIn(Request $request, User $user): Response
    {
        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put(['login.id' => $user->getKey(), 'login.remember' => false]);

            return redirect()->route('two-factor.login');
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return app(LoginResponse::class)->toResponse($request);
    }

    private function isEmailVerified(object $googleUser): bool
    {
        return filter_var($googleUser->user['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    private function failure(string $message): RedirectResponse
    {
        return redirect()->route('login')->with(self::ERROR_SESSION_KEY, $message);
    }
}
