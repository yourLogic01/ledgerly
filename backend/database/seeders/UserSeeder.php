<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tanpa Hash::make: model User punya cast 'password' => 'hashed'.
        User::updateOrCreate(
            ['email' => 'admin@ledgerly.test'],
            [
                'name' => 'Admin Ledgerly',
                'password' => 'password',
            ],
        );
    }
}
