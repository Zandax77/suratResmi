<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@undangan.app'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@undangan.app',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->command->info('Admin account ready:');
        $this->command->line('  Email    : admin@undangan.app');
        $this->command->line('  Password : admin123');
    }
}
