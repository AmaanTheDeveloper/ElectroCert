<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ])->validateWithBag('updateProfileInformation');

        // Upload New Profile Photo
        if (!empty($input['photo'])) {

            // Delete old photo
            if ($user->profile_photo_path &&
                Storage::disk('public')->exists($user->profile_photo_path)) {

                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Store new photo
            $path = $input['photo']->store('profile-photos', 'public');

            $user->profile_photo_path = $path;
        }

        // Email verification check
        if (
            $input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail
        ) {

            $this->updateVerifiedUser($user, $input);

            if (!empty($input['photo'])) {
                $user->save();
            }

            return;
        }

        // Update user information
        $user->forceFill([
            'name'  => $input['name'],
            'email' => $input['email'],
        ]);

        $user->save();
    }

    /**
     * Update verified user's information.
     *
     * @param array<string,mixed> $input
     */
    protected function updateVerifiedUser(User $user, array $input): void
    {
        $user->forceFill([
            'name' => $input['name'],
            'email' => $input['email'],
            'email_verified_at' => null,
        ]);

        $user->save();

        $user->sendEmailVerificationNotification();
    }
}