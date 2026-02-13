<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileService
{
    /**
     * Update the user's profile with the given validated data.
     * Only updates keys that are present; hashes password when provided.
     *
     * @param  array{name?: string, personal_identity_number?: string, password?: string}  $data
     */
    public function update(User $user, array $data): User
    {
        if (array_key_exists('name', $data)) {
            $user->name = $data['name'];
        }
        if (array_key_exists('personal_identity_number', $data)) {
            $user->personal_identity_number = $data['personal_identity_number'];
        }
        if (isset($data['password']) && $data['password'] !== '') {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return $user;
    }
}
