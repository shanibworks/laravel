<?php

namespace App\Services;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class AddressService
{
    public function getUserAddresses(User $user): Collection
    {
        return Address::where('user_id', $user->id)->get();
    }

    public function store(User $user, array $data): Address
    {
        if (!empty($data['is_default'])) {
            Address::where('user_id', $user->id)->update(['is_default' => false]);
        }

        $data['user_id'] = $user->id;
        return Address::create($data);
    }

    public function update(User $user, Address $address, array $data): Address
    {
        if ($address->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'address' => ['Address not found.'],
            ]);
        }

        if (!empty($data['is_default'])) {
            Address::where('user_id', $user->id)->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($data);
        return $address->fresh();
    }

    public function destroy(User $user, Address $address): void
    {
        if ($address->user_id !== $user->id) {
            throw ValidationException::withMessages([
                'address' => ['Address not found.'],
            ]);
        }

        $address->delete();
    }
}