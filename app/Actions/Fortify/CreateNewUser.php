<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $input['phone'] = PhoneNumber::normalize($input['phone'] ?? '');

        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ], [
            'phone.regex' => 'شماره تلفن باید با ۰۹ شروع شود و ۱۱ رقم باشد.',
        ], [
            'name' => 'نام',
            'phone' => 'شماره تلفن',
            'password' => 'رمز عبور',
        ])->validate();

        return User::query()->create([
            'name' => $input['name'],
            'phone' => $input['phone'],
            'password' => $input['password'],
        ]);
    }
}
