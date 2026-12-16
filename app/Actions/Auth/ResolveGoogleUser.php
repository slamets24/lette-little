<?php

namespace App\Actions\Auth;

use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class ResolveGoogleUser
{
    /**
     * Find the user for a Google identity, linking or creating one as needed.
     */
    public function resolve(SocialiteUser $googleUser): User
    {
        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $googleUser->getEmail())->first();

        return $user === null
            ? $this->createUser($googleUser)
            : $this->linkUser($user, $googleUser);
    }

    private function createUser(SocialiteUser $googleUser): User
    {
        $user = new User([
            'name' => $googleUser->getName() ?: $googleUser->getEmail(),
            'email' => $googleUser->getEmail(),
            'email_verified_at' => now(),
        ]);
        $user->google_id = $googleUser->getId();
        $user->save();

        return $user;
    }

    private function linkUser(User $user, SocialiteUser $googleUser): User
    {
        $user->google_id ??= $googleUser->getId();

        if ($user->email_verified_at === null) {
            // The email was never proven by whoever registered it, so drop any
            // password they set before the real owner proved it through Google.
            $user->email_verified_at = now();
            $user->password = null;
        }

        $user->save();

        return $user;
    }
}
