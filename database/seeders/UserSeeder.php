<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ PAKAI firstOrCreate (gak error kalau udah ada)
        User::firstOrCreate(
            ['email' => 'admin@iot.local'], // Cari berdasarkan email
            [ // Kalau gak ada, bikin baru dengan data ini:
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator@iot.local'],
            [
                'name' => 'Operator',
                'password' => Hash::make('password123'),
                'role' => 'operator',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Users synced successfully!');
        $this->command->info('📧 Admin: admin@iot.local / password123');
        $this->command->info('📧 Operator: operator@iot.local / password123');
    }
}
