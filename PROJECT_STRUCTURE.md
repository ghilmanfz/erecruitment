# Struktur Proyek E-Recruitment

## Filosofi Foldering

### Pendekatan: **Hybrid** (Laravel Standard + Domain-Driven Design ringan)

**Alasan:**
- Laravel standard (app/Models, app/Http) → familiar untuk developer Laravel
- Domain folder (app/Domain) → grouping logic bisnis kompleks (OTP, Notification)
- **TIDAK full DDD** (no aggregate, no value object strict) → overkill untuk MVP

---

## Tree Struktur

```
app/
├── Domain/                          # Logic bisnis kompleks (reusable)
│   ├── Auth/
│   │   ├── Services/
│   │   │   └── OtpService.php      # Generate, verify, revoke OTP
│   │   ├── Requests/
│   │   │   ├── RegisterRequest.php
│   │   │   ├── RequestOtpRequest.php
│   │   │   └── VerifyOtpRequest.php
│   │   └── Rules/
│   │       └── IndonesianPhoneNumber.php
│   │
│   ├── Notification/
│   │   ├── Services/
│   │   │   ├── NotifyCandidateService.php
│   │   │   └── WhatsAppService.php
│   │   ├── Channels/
│   │   │   └── WhatsAppChannel.php
│   │   └── Templates/
│   │       ├── OtpEmail.php
│   │       ├── ApplicationConfirmationEmail.php
│   │       ├── StatusChangedEmail.php
│   │       └── InterviewInvitationEmail.php
│   │
│   └── Recruitment/
│       ├── Services/
│       │   ├── ApplicationService.php
│       │   └── FileService.php
│       └── Enums/
│           ├── ApplicationStatus.php
│           └── JobType.php
│
├── Filament/
│   ├── Resources/
│   │   ├── JobResource.php
│   │   ├── JobResource/
│   │   │   ├── Pages/
│   │   │   │   ├── ListJobs.php
│   │   │   │   ├── CreateJob.php
│   │   │   │   └── EditJob.php
│   │   │   └── RelationManagers/
│   │   │       └── ApplicationsRelationManager.php
│   │   │
│   │   ├── ApplicationResource.php
│   │   ├── ApplicationResource/
│   │   │   ├── Pages/
│   │   │   │   ├── ListApplications.php
│   │   │   │   ├── ViewApplication.php
│   │   │   │   └── EditApplication.php
│   │   │   └── RelationManagers/
│   │   │       ├── NotesRelationManager.php
│   │   │       └── FilesRelationManager.php
│   │   │
│   │   ├── InterviewResource.php
│   │   ├── InterviewResource/
│   │   │   └── Pages/
│   │   │       ├── ListInterviews.php
│   │   │       ├── CreateInterview.php
│   │   │       └── EditInterview.php
│   │   │
│   │   └── NotificationLogResource.php
│   │       └── Pages/
│   │           └── ListNotificationLogs.php
│   │
│   └── Widgets/
│       └── StatsOverview.php        # Dashboard: total job, aplikasi, dll
│
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── OtpLoginController.php
│   │   │   └── RegisterController.php
│   │   │
│   │   ├── Candidate/
│   │   │   ├── JobController.php
│   │   │   ├── ApplicationController.php
│   │   │   └── ProfileController.php
│   │   │
│   │   └── FileController.php       # Download CV (signed URL)
│   │
│   ├── Middleware/
│   │   ├── EnsureUserIsCandidate.php
│   │   └── TrackAuditLog.php
│   │
│   └── Requests/
│       └── Candidate/
│           ├── ApplyJobRequest.php
│           └── UpdateProfileRequest.php
│
├── Models/
│   ├── User.php
│   ├── OtpCode.php
│   ├── Job.php
│   ├── Application.php
│   ├── ApplicationNote.php
│   ├── Interview.php
│   ├── FileAsset.php
│   ├── NotificationLog.php
│   └── AuditLog.php
│
├── Notifications/
│   ├── OtpCodeNotification.php
│   ├── ApplicationConfirmedNotification.php
│   ├── ApplicationStatusChangedNotification.php
│   └── InterviewInvitationNotification.php
│
├── Observers/
│   ├── ApplicationObserver.php      # Auto-notify on status change
│   └── InterviewObserver.php        # Auto-notify on create/update
│
├── Policies/
│   ├── ApplicationPolicy.php
│   └── FileAssetPolicy.php
│
├── Providers/
│   ├── AppServiceProvider.php       # Register observer, custom validator
│   ├── AuthServiceProvider.php      # Register policy
│   ├── FilamentServiceProvider.php  # Filament config
│   └── RouteServiceProvider.php
│
└── Jobs/
    ├── SendEmailNotification.php
    ├── SendWhatsAppNotification.php
    └── CleanupExpiredOtpCodes.php   # Scheduled job
│
config/
├── filesystems.php                   # S3 disk config
├── queue.php                         # Redis/database queue
├── mail.php                          # Resend/SMTP
└── services.php                      # WhatsApp API credentials
│
database/
├── factories/
│   ├── UserFactory.php
│   ├── JobFactory.php
│   └── ApplicationFactory.php
│
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2024_11_10_000003_create_otp_codes_table.php
│   ├── 2024_11_10_000004_create_jobs_table.php
│   ├── 2024_11_10_000005_create_file_assets_table.php
│   ├── 2024_11_10_000006_create_applications_table.php
│   ├── 2024_11_10_000007_create_application_notes_table.php
│   ├── 2024_11_10_000008_create_interviews_table.php
│   ├── 2024_11_10_000009_create_notification_logs_table.php
│   └── 2024_11_10_000010_create_audit_logs_table.php
│
└── seeders/
    ├── DatabaseSeeder.php
    ├── AdminSeeder.php
    └── JobSeeder.php
│
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php             # Layout kandidat
│   │   └── guest.blade.php           # Layout auth
│   │
│   ├── auth/
│   │   ├── register.blade.php
│   │   ├── request-otp.blade.php
│   │   └── verify-otp.blade.php
│   │
│   ├── candidate/
│   │   ├── jobs/
│   │   │   ├── index.blade.php       # Daftar lowongan
│   │   │   ├── show.blade.php        # Detail lowongan
│   │   │   └── apply.blade.php       # Form apply
│   │   │
│   │   ├── applications/
│   │   │   ├── index.blade.php       # Riwayat lamaran
│   │   │   └── show.blade.php        # Detail lamaran
│   │   │
│   │   └── profile/
│   │       └── edit.blade.php
│   │
│   └── emails/
│       ├── otp.blade.php
│       ├── application-confirmed.blade.php
│       ├── status-changed.blade.php
│       └── interview-invitation.blade.php
│
├── css/
│   └── app.css
│
└── js/
    └── app.js
│
routes/
├── web.php                           # Kandidat routes
├── console.php                       # Scheduled commands
└── api.php                           # (Reserved untuk mobile app)
│
tests/
├── Unit/
│   ├── OtpServiceTest.php
│   ├── ApplicationServiceTest.php
│   └── WhatsAppServiceTest.php
│
└── Feature/
    ├── Auth/
    │   ├── RegisterTest.php
    │   ├── OtpLoginTest.php
    │   └── RateLimitTest.php
    │
    ├── Candidate/
    │   ├── ApplyJobTest.php
    │   ├── ViewApplicationTest.php
    │   └── DownloadCvTest.php
    │
    └── Admin/
        ├── ManageJobTest.php
        ├── ChangeApplicationStatusTest.php
        └── ScheduleInterviewTest.php
│
storage/
├── app/
│   ├── private/
│   │   └── cvs/                      # CV storage (not public)
│   └── public/
│
└── logs/
    └── laravel.log
│
docker/
├── Dockerfile
├── docker-compose.yml
└── nginx.conf
│
.env.example
README.md
DEPLOYMENT.md
```

---

## Penjelasan Keputusan Struktur

### 1. `app/Domain/` - Domain Layer
**Kenapa Pisah dari `app/Services/`:**
- Domain = logic bisnis inti (OTP, Notification) yang reusable
- Services di dalam Domain = concrete implementation
- Contoh: `OtpService` bisa dipakai dari web controller, API, atau command line

**Trade-off:**
- Positif: Separation of concern, testable, reusable
- Negatif: Lebih banyak folder (developer baru mungkin bingung)
- **Mitigasi:** Namespace jelas (`App\Domain\Auth\Services`)

---

### 2. `app/Filament/` - Admin Panel
**Kenapa Pisah dari `app/Http/Controllers/Admin/`:**
- Filament punya konvensi sendiri (Resource, Pages, RelationManagers)
- Menghindari konflik namespace dengan web controller

**Trade-off:**
- Positif: Clear separation (admin vs kandidat)
- Negatif: Jika nanti butuh custom admin page (non-Filament) → buat di `Http/Controllers/Admin/`

---

### 3. `app/Observers/` - Event Handling
**Kenapa Pakai Observer, bukan Event Listener:**
- Observer = specific untuk Eloquent event (created, updated, deleted)
- Lebih simple untuk use case "ketika Application status berubah → kirim notif"

**Alternatif (Event + Listener):**
```php
// Event
event(new ApplicationStatusChanged($application));

// Listener
class SendStatusChangeNotification {
    public function handle(ApplicationStatusChanged $event) { ... }
}
```

**Keputusan:** Observer untuk Eloquent event, Event/Listener untuk business event kompleks (misal: "Selesaikan onboarding kandidat diterima")

---

### 4. `database/migrations/` - Naming Convention
**Format:** `YYYY_MM_DD_NNNNNN_create_table_name.php`
**Urutan:**
1. users (base table)
2. cache, jobs (Laravel default)
3. otp_codes (depend on users)
4. file_assets (independent)
5. jobs (lowongan, independent)
6. applications (depend on users, jobs, file_assets)
7. application_notes (depend on applications)
8. interviews (depend on applications)
9. notification_logs (polymorphic, independent)
10. audit_logs (independent)

**Alasan Urutan:**
- Foreign key dependency (parent table harus exist dulu)
- Rollback safe (down() bisa drop tanpa error constraint)

---

### 5. `resources/views/` - Blade Template Organization
**Struktur:**
- `layouts/` → Base layout (navbar, footer, meta tag)
- `auth/` → Auth flow (register, OTP)
- `candidate/` → Kandidat dashboard
- `emails/` → Email template (HARUS ada plain text version juga)

**Kenapa TIDAK pakai Livewire:**
- Livewire = overkill untuk form sederhana
- Blade + Alpine.js (via Tailwind) cukup untuk interactivity
- **TODO:** Jika nanti butuh real-time (chat interview), tambah Livewire/Inertia

---

### 6. `tests/` - Test Organization
**Unit Test:**
- Service classes (pure logic, no DB)
- Validation rules
- Helper functions

**Feature Test:**
- End-to-end flow (HTTP request → response)
- Database interaction (factory, assertion)

**Kenapa TIDAK test Filament Resource:**
- Filament Resource = mostly declarative (form, table schema)
- Cost-benefit rendah (testing effort tinggi, bug risk rendah)
- **Alternative:** Manual QA untuk admin panel

---

### 7. Docker Structure
**Multi-container:**
- `app` → PHP-FPM + Laravel
- `nginx` → Web server (reverse proxy)
- `postgres` → Database
- `redis` → Queue + cache
- `worker` → Queue worker (php artisan queue:work)

**Kenapa Pisah Container:**
- Scalable (bisa horizontal scale app tanpa scale DB)
- Isolation (worker crash tidak affect web request)

---

## Dependency Graph

```
User
├── OtpCode (1:many)
├── Application (1:many)
│   ├── Job (many:1)
│   ├── FileAsset (CV) (many:1)
│   ├── ApplicationNote (1:many)
│   └── Interview (1:1 atau 1:many jika multi-stage)
├── FileAsset (owner) (1:many)
└── NotificationLog (polymorphic 1:many)

Job
├── Application (1:many)

Application
├── NotificationLog (polymorphic 1:many)
```

**Polymorphic `notifiable`:**
- User → OTP notification, welcome email
- Application → status change notification, interview invitation

---

## File Naming Convention

### Models
- Singular, PascalCase: `User.php`, `Application.php`
- Match table name (plural): `users`, `applications`

### Controllers
- Suffix `Controller`: `JobController.php`
- Grouped by actor: `Candidate/`, `Auth/`

### Requests
- Suffix `Request`: `ApplyJobRequest.php`
- Verb-first: `StoreApplicationRequest`, `UpdateProfileRequest`

### Services
- Suffix `Service`: `OtpService.php`
- Grouped by domain: `Domain/Auth/Services/`

### Migrations
- Prefix timestamp: `2024_11_10_000003_`
- Snake_case: `create_otp_codes_table.php`

---

## Import & Autoload Strategy

**PSR-4 Autoload (composer.json):**
```json
{
  "autoload": {
    "psr-4": {
      "App\\": "app/",
      "Database\\Seeders\\": "database/seeders/",
      "Database\\Factories\\": "database/factories/"
    }
  }
}
```

**Contoh Import:**
```php
use App\Domain\Auth\Services\OtpService;
use App\Filament\Resources\JobResource;
use App\Models\Application;
```

**Helper Functions:**
- Tetap di `bootstrap/app.php` atau `app/helpers.php` (jika butuh global function)
- Contoh: `format_phone()`, `mask_email()`

---

## Environment-Specific Config

### Development (.env.local)
```env
APP_ENV=local
APP_DEBUG=true
QUEUE_CONNECTION=sync         # No queue delay
MAIL_MAILER=log               # Email ke log file
WHATSAPP_ENABLED=false        # Mock WhatsApp
FILESYSTEM_DISK=local
```

### Production (.env.production)
```env
APP_ENV=production
APP_DEBUG=false
QUEUE_CONNECTION=redis
MAIL_MAILER=smtp              # atau resend
WHATSAPP_ENABLED=true
FILESYSTEM_DISK=s3
```

**Load via:** `config('services.whatsapp.enabled')`

---

## Konklusi Struktur

| Folder | Purpose | Complexity | Justification |
|--------|---------|------------|---------------|
| Domain/ | Business logic | Medium | Reusable, testable, separation |
| Filament/ | Admin UI | Low | Filament convention |
| Http/Controllers/ | Request handling | Low | Thin controller, delegate ke service |
| Models/ | Data layer | Low | Eloquent ORM |
| Observers/ | Auto-trigger logic | Medium | Decouple event dari controller |
| Jobs/ | Async task | Medium | Offload heavy task (email, WA) |

**Prinsip:**
- **Thin Controller:** Logic di Service/Observer, controller cuma routing
- **Fat Model (opsional):** Accessor, scope, relasi di Model
- **Service untuk logic kompleks:** OTP verification, notification orchestration

