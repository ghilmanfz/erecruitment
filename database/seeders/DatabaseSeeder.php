<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * 
     * URUTAN PENTING:
     * 1. AdminSeeder → Buat admin user (required untuk JobSeeder)
     * 2. JobSeeder → Buat sample lowongan
     * 
     * Development only:
     * - Test kandidat (di AdminSeeder)
     * - Sample applications (uncomment jika perlu testing)
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            JobSeeder::class,
        ]);

        $this->command->info('🎉 Database seeded successfully!');
        $this->command->info('');
        $this->command->info('📧 Admin Login:');
        $this->command->info('   Email: admin@erecruitment.local');
        $this->command->info('   Password: password');
        $this->command->warn('   ⚠️  GANTI PASSWORD setelah login!');
        $this->command->info('');
        $this->command->info('🔗 Akses Filament Admin: /admin');
    }
}
