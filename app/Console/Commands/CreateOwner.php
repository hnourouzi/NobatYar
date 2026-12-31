<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

#[Signature('app:create-owner')]
#[Description('Create the initial owner of the application')]
class CreateOwner extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        if(User::query()->exists()) {
            $this->error('Owner already exists');
            return;
        }

        $name = $this->ask('Enter the name of the owner');
        $phone = $this->ask('Enter the phone number of the owner');
        $password = $this->secret('Enter the password for the owner');
        $passwordConfirmation = $this->secret('Confirm the password');

        try{
            Validator::make([
                'name' => $name,
                'phone' => $phone,
                'password' => $password,
            ], [
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
                'password' => ['required', 'string', 'min:8'],
            ])->validate();
            if ($password !== $passwordConfirmation) {
                throw ValidationException::withMessages([
                    'password' => 'Passwords do not match.',
                ]);
            }
        } catch (ValidationException $exception) {
            $this->error($exception->getMessage());
            return self::FAILURE;
        }
        DB::transaction(function () use ($name, $phone, $password) {
            User::query()->create([
                'name' => $name,
                'phone' => $phone,
                'password' => Hash::make($password),
            ]);
        });
        $this->info('Owner created successfully');
        return self::SUCCESS;
    }
}
