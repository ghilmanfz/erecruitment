<?php

namespace Database\Seeders;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * DECISIONS:
     * 1. Seed 2-3 contoh lowongan (real-world example)
     * 2. Status: Published (bisa langsung dilihat kandidat)
     * 3. Screening questions: Realistic (5W1H)
     * 4. created_by: Ambil admin pertama dari DB
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->command->error('❌ Admin user not found. Run AdminSeeder first.');
            return;
        }

        // Job 1: Backend Engineer
        JobListing::create([
            'title' => 'Backend Engineer - Laravel',
            'slug' => Str::slug('Backend Engineer - Laravel'),
            'description' => <<<'MD'
## Deskripsi Pekerjaan

Kami mencari **Backend Engineer** berpengalaman untuk bergabung dengan tim Engineering kami. 

### Tanggung Jawab:
- Develop & maintain RESTful API menggunakan Laravel
- Optimasi query database (PostgreSQL/MySQL)
- Integrasi third-party services (payment gateway, WhatsApp API, dll)
- Code review & mentoring junior developer
- Deploy aplikasi ke cloud (AWS/GCP/Azure)

### Kualifikasi:
- Min. 2 tahun pengalaman Laravel (v9+)
- Menguasai Eloquent ORM, Queue, Cache
- Pengalaman dengan Git, Docker, CI/CD
- Familiar dengan TDD/BDD (PHPUnit/Pest)
- **Nice to have:** PostgreSQL, Redis, Elasticsearch

### Benefit:
- Gaji kompetitif (sesuai pengalaman)
- Remote-friendly (WFH 3 hari/minggu)
- Asuransi kesehatan
- Budget training & conference
MD,
            'location' => 'Jakarta (Hybrid)',
            'job_type' => 'full-time',
            'department' => 'Engineering',
            'salary_min' => 10_000_000, // 10 juta
            'salary_max' => 18_000_000, // 18 juta
            'is_published' => true,
            'published_at' => now(),
            'closes_at' => now()->addDays(30), // 30 hari dari sekarang
            'screening_questions' => json_encode([
                'Ceritakan pengalaman Anda mengembangkan aplikasi dengan Laravel (proyek, role, tech stack).',
                'Bagaimana Anda menangani slow query yang mempengaruhi performance aplikasi?',
                'Jelaskan pengalaman Anda dengan Queue & Job di Laravel (use case, challenge).',
                'Kenapa Anda tertarik bergabung dengan perusahaan kami?',
            ]),
            'created_by' => $admin->id,
        ]);

        // Job 2: Frontend Engineer
        JobListing::create([
            'title' => 'Frontend Engineer - Vue.js/React',
            'slug' => Str::slug('Frontend Engineer - Vue.js/React'),
            'description' => <<<'MD'
## Deskripsi Pekerjaan

Bergabunglah dengan tim Product kami untuk membangun user interface yang beautiful & performant!

### Tanggung Jawab:
- Develop responsive web app dengan Vue.js atau React
- Kolaborasi dengan Designer (Figma to Code)
- Optimasi performance (Lighthouse score >90)
- Maintain component library (Storybook)
- Cross-browser testing

### Kualifikasi:
- Min. 2 tahun pengalaman Vue.js atau React
- Menguasai TypeScript, Tailwind CSS
- Familiar dengan state management (Pinia/Vuex, Redux)
- Pengalaman dengan API integration (REST/GraphQL)
- **Nice to have:** Nuxt.js, Next.js, testing (Vitest, Jest)

### Benefit:
- Gaji 9-15 juta (negotiable)
- Work from anywhere (fully remote)
- Macbook provided
- Annual company retreat
MD,
            'location' => 'Remote',
            'job_type' => 'full-time',
            'department' => 'Product',
            'salary_min' => 9_000_000,
            'salary_max' => 15_000_000,
            'is_published' => true,
            'published_at' => now(),
            'closes_at' => now()->addDays(45),
            'screening_questions' => json_encode([
                'Apa framework JavaScript favorit Anda dan kenapa? (Vue vs React)',
                'Bagaimana Anda mengoptimasi performance frontend app yang heavy?',
                'Ceritakan pengalaman Anda bekerja dengan Designer (Figma collaboration).',
            ]),
            'created_by' => $admin->id,
        ]);

        // Job 3: QA Engineer (internship)
        JobListing::create([
            'title' => 'QA Engineer Intern',
            'slug' => Str::slug('QA Engineer Intern'),
            'description' => <<<'MD'
## Program Internship QA Engineer

Kesempatan untuk fresh graduate atau mahasiswa tingkat akhir untuk belajar Quality Assurance!

### Yang Akan Kamu Pelajari:
- Manual testing (functional, UI/UX, regression)
- Automated testing (Selenium, Cypress)
- API testing (Postman, Newman)
- Bug tracking (Jira, Linear)
- Agile methodology (Scrum, sprint planning)

### Kualifikasi:
- Mahasiswa S1 IT (semester 6+) atau fresh graduate
- Familiar dengan basic programming (any language)
- Detail-oriented & strong analytical skill
- Good communication (untuk bug report)

### Benefit:
- Uang saku 3-5 juta/bulan
- Mentoring dari Senior QA
- Certificate setelah 6 bulan
- Peluang full-time hire setelah internship
MD,
            'location' => 'Bandung (On-site)',
            'job_type' => 'internship',
            'department' => 'QA',
            'salary_min' => 3_000_000,
            'salary_max' => 5_000_000,
            'is_published' => true,
            'published_at' => now(),
            'closes_at' => now()->addDays(60),
            'screening_questions' => json_encode([
                'Apa motivasi Anda untuk berkarir di bidang QA/Testing?',
                'Apakah Anda punya pengalaman testing (manual/automation) sebelumnya? Jelaskan.',
            ]),
            'created_by' => $admin->id,
        ]);

        // Job 4: Draft job (belum published, untuk testing admin panel)
        JobListing::create([
            'title' => 'DevOps Engineer (Draft)',
            'slug' => Str::slug('DevOps Engineer Draft'),
            'description' => 'Draft job - masih dalam review.',
            'location' => 'Jakarta',
            'job_type' => 'full-time',
            'department' => 'Infrastructure',
            'is_published' => false, // Draft
            'created_by' => $admin->id,
        ]);

        $this->command->info('✅ Sample jobs seeded successfully.');
        $this->command->info('   - 3 Published jobs (Backend, Frontend, QA Intern)');
        $this->command->info('   - 1 Draft job (DevOps)');
    }
}
