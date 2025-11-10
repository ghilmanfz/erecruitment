<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * CRITICAL SECURITY:
     * 1. Password HARUS diganti setelah first login production
     * 2. Default password hanya untuk development
     * 3. Production: Gunakan password generator (min 16 char, random)
     * 
     * DECISIONS:
     * 1. Email: admin@erecruitment.local (jelas ini development)
     * 2. Password: "password" (Laravel convention untuk seed)
     * 3. email_verified_at: NOW (admin langsung verified)
     * 4. role: admin (akses Filament)
     */
    public function run(): void
    {
        // Admin utama
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@erecruitment.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // GANTI di production!
            'role' => 'admin',
            // Candidate fields = NULL (admin tidak perlu)
        ]);

        // Optional: HR user (role admin, tapi different permission di future)
        User::create([
            'name' => 'HR Manager',
            'email' => 'hr@erecruitment.local',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Development only: Dummy candidate untuk testing
        if (app()->environment('local', 'development')) {
            User::create([
                'name' => 'Test Kandidat',
                'email' => 'kandidat@example.com',
                'email_verified_at' => now(),
                'password' => null, // OTP-only
                'role' => 'candidate',
                'phone_whatsapp' => '+6281234567890',
                'domicile' => 'Jakarta',
                'linkedin_url' => 'https://linkedin.com/in/test-kandidat',
                'bio' => 'Backend developer with 3 years experience in Laravel & PostgreSQL.',
            ]);
        }

        $this->command->info('✅ Admin users seeded successfully.');
        $this->command->warn('⚠️  DEFAULT PASSWORD: "password" - GANTI SEGERA di production!');
    }
}
