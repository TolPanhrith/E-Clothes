<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Create one account so the login page is testable.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'rith@gmail.com'],
            [
                'name' => 'Rith',
                'password' => 'password',
            ],
        );
    }
}
