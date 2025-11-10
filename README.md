# 🎯 E-Recruitment System - PT A
## Sistem Penerimaan Kerja (ATS) dengan Laravel + Filament

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-blue.svg)](https://php.net)
[![Filament](https://img.shields.io/badge/Filament-4.1-orange.svg)](https://filamentphp.com)
[![Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen.svg)](https://github.com)

---

## ✨ FEATURES

### 🔐 **Authentication**
- ✅ **Passwordless OTP Login** (Email-based, HMAC-SHA256 hashed)
- ✅ **Rate Limiting** (3 requests/5min per email, 10 requests/10min per IP)
- ✅ **Auto-create User** on first OTP login
- ✅ **5-minute OTP expiry** dengan countdown timer
- ✅ **Single-use OTP** (auto-revoke after verification)

### 💼 **Job Management (Kandidat)**
- ✅ **Browse Published Jobs** (public access, no login required)
- ✅ **Job Detail** dengan Markdown description
- ✅ **Apply Job** (CV upload PDF max 5MB, cover letter, screening questions)
- ✅ **My Applications** (track status: pending → screening → interview → accepted/rejected)
- ✅ **Prevent Duplicate Apply** (1 kandidat = 1 aplikasi per job)

### 🎛️ **Admin Panel (Filament)**
- ✅ **Job Listing CRUD** (Markdown editor, repeater screening questions, auto-slug)
- ✅ **Application Review** (view CV, screening answers, update status dengan FSM validation)
- ✅ **Interview Management** (schedule, track status)
- ✅ **Advanced Filters** (status, job type, date range)
- ✅ **Aplikasi Count** per job (badge counter)
- ✅ **Download CV** (secure private storage)

### 🔔 **Notifications**
- ✅ **Email Notification** (OTP code, Bahasa Indonesia template)
- ✅ **Queue Support** (async email sending via database queue)
- 🟡 **WhatsApp Notification** (TODO: integrate Fonnte/Wablas API)

### 🛡️ **Security**
- ✅ **CSRF Protection** (Laravel default)
- ✅ **XSS Prevention** (Blade {{ }} escaping)
- ✅ **SQL Injection Prevention** (Eloquent ORM, prepared statements)
- ✅ **File Upload Validation** (PDF only, MIME type check, filename sanitization)
- ✅ **Private Storage** (CV tidak langsung accessible)
- ✅ **PII Masking** (email, phone di logs)
- ✅ **Rate Limiting** (prevent brute force, spam)

---

## 🚀 QUICK START (15 Menit)

### 1. **Clone & Setup Environment**

```bash
# Clone/copy project
cd c:\laragon\www\erecruitment

# Copy .env
copy .env.example .env

# Edit .env (minimal untuk development):
# APP_NAME="E-Recruitment PT A"
# APP_TIMEZONE=Asia/Jakarta
# APP_LOCALE=id
# DB_DATABASE=erecruitmentdb
# DB_USERNAME=root
# DB_PASSWORD=
# MAIL_MAILER=log  # development mode
```

### 2. **Install Dependencies**

```bash
composer install
npm install
npm run build
```

### 3. **Generate Key & Migrate Database**

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

**Expected Output:**
```
✅ Admin users seeded successfully.
⚠️  DEFAULT PASSWORD: "password" - GANTI SEGERA di production!
✅ Sample jobs seeded successfully.
   - 3 Published jobs (Backend, Frontend, QA)
   - 1 Draft job (DevOps)

📧 Admin Login:
   Email: admin@erecruitment.local
   Password: password

🔗 Akses Admin Panel: http://localhost:8000/admin
🔗 Kandidat Login (OTP): http://localhost:8000/login
```

### 4. **Start Server**

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Queue worker (untuk email notifications)
php artisan queue:work

# Terminal 3: Vite dev server (optional, jika edit CSS/JS)
npm run dev
```

### 5. **Test System**

#### **Admin Panel:**
- Akses: **http://localhost:8000/admin**
- Login: `admin@erecruitment.local` / `password`
- Test: Create job, review applications, update status

#### **Kandidat Flow:**
- Akses: **http://localhost:8000/login**
- Input email: `test@example.com`
- Check OTP code: `storage/logs/laravel.log` (cari "local.INFO")
- Verify OTP → Browse jobs → Apply job

---

## 📁 STRUKTUR PROYEK

```
app/
├── Domain/Auth/Services/
│   └── OtpService.php               # ✅ OTP generation, verification, sending
│
├── Filament/Resources/
│   ├── JobListings/                 # ✅ Job CRUD (form, table, pages)
│   ├── Applications/                # ✅ Application review (status management)
│   └── Interviews/                  # ✅ Interview scheduling
│
├── Http/Controllers/
│   ├── Auth/
│   │   └── OtpLoginController.php   # ✅ OTP request, verify, login, logout
│   └── Candidate/
│       ├── JobController.php        # ✅ Job listing, detail
│       └── ApplicationController.php # ✅ Apply job, my applications, withdraw
│
├── Models/                          # ✅ User, JobListing, Application, Interview, OtpCode, FileAsset
├── Notifications/
│   └── OtpCodeNotification.php      # ✅ Email template (Bahasa Indonesia)
├── Enums/
│   ├── ApplicationStatus.php        # ✅ FSM: pending → screening → interview → accepted/rejected
│   └── JobType.php                  # ✅ full-time, part-time, contract, internship
└── Observers/
    ├── ApplicationObserver.php      # ✅ Auto-notify on status change
    └── InterviewObserver.php        # ✅ Auto-notify on interview scheduled

database/
├── migrations/                      # ✅ 9 tables (users, job_listings, applications, dll)
└── seeders/                         # ✅ Admin users + sample jobs

resources/views/
├── auth/
│   ├── request-otp.blade.php        # ✅ Login form dengan info box
│   └── verify-otp.blade.php         # ✅ OTP form dengan countdown timer (Alpine.js)
└── candidate/
    ├── jobs/
    │   ├── index.blade.php          # ✅ Job listing (grid layout, pagination)
    │   ├── show.blade.php           # ✅ Job detail (apply button conditional)
    │   └── apply.blade.php          # ✅ Apply form (CV upload, screening questions)
    └── applications/
        ├── index.blade.php          # ✅ My applications (status badge)
        └── show.blade.php           # ✅ Application detail (CV info, cover letter)
```

---

## 📊 DATABASE SCHEMA

### **Core Tables:**
- `users` - Admin & kandidat (role-based, OTP-only for candidates)
- `otp_codes` - OTP authentication (HMAC-SHA256 hashed, 5min expiry)
- `job_listings` - Lowongan kerja (Markdown description, JSON screening questions)
- `applications` - Lamaran kandidat (FSM status, JSON screening answers)
- `interviews` - Jadwal interview (hr/technical/user/final types)
- `file_assets` - CV & documents (private storage, SHA256 checksum)
- `application_notes` - Catatan HR per aplikasi
- `audit_logs` - Application status changes (audit trail)
- `notification_logs` - Email/WhatsApp delivery tracking

---

## 🔐 SECURITY & VALIDATION

### **Authentication:**
- OTP hashed dengan HMAC-SHA256 (tidak plaintext di database)
- Rate limiting: 3 requests/5min per email, 10 requests/10min per IP
- Auto-revoke OTP setelah digunakan (single-use)
- Session-based auth setelah OTP verified

### **File Upload:**
- PDF only (double-check MIME type)
- Max 5MB per file
- Filename sanitization (prevent directory traversal)
- Private storage (`storage/app/private`)
- SHA256 checksum untuk integrity check

### **Application Security:**
- CSRF protection (semua POST requests)
- XSS prevention (Blade escaping {{ }})
- SQL injection prevention (Eloquent ORM)
- Mass assignment protection ($fillable di semua models)

---

## 🧪 TESTING (Development)

### **Manual Testing:**
1. **OTP Login Flow:**
   - Request OTP → Check log → Verify → Login success
2. **Job Application:**
   - Browse jobs → View detail → Apply → Upload CV → Submit
3. **Admin Panel:**
   - Login admin → Create job → Review application → Update status
4. **Rate Limiting:**
   - Request OTP 4x → Expected: Rate limit error

### **Automated Tests (TODO):**
```bash
php artisan test
./vendor/bin/pest

# Coverage
./vendor/bin/pest --coverage --min=80
```

---

## 📖 DOKUMENTASI LENGKAP

- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Production deployment guide (Nginx, Supervisor, SSL, backups)
- **[PRODUCTION_CHECKLIST.md](PRODUCTION_CHECKLIST.md)** - Pre-launch checklist (security, performance, monitoring)
- **[ARCHITECTURE_DECISIONS.md](ARCHITECTURE_DECISIONS.md)** - Keputusan teknis dengan analisis positif/negatif
- **[CODE_EXAMPLES.md](CODE_EXAMPLES.md)** - Template lengkap untuk Controllers, Views
- **[TESTING_GUIDE.md](TESTING_GUIDE.md)** - Manual testing scenarios

---

## 🚀 PRODUCTION DEPLOYMENT

**Quick Guide:**

1. **Setup Production Server** (Ubuntu 22.04 + Nginx + PHP 8.3)
2. **Configure .env** (database, email SMTP, S3, Redis)
3. **Run migrations** (`php artisan migrate --force`)
4. **Setup Queue Worker** (Supervisor)
5. **Configure Nginx** + SSL (Let's Encrypt)
6. **Optimize** (`php artisan config:cache`, `route:cache`, `view:cache`)

**Full guide:** [DEPLOYMENT.md](DEPLOYMENT.md)

---

## 🛠️ TECH STACK

- **Backend:** Laravel 12.37, PHP 8.3
- **Database:** MySQL 8.0 (Eloquent ORM)
- **Admin Panel:** Filament v4.1.10
- **Frontend:** Blade + Tailwind CSS (CDN) + Alpine.js
- **Queue:** Database queue (Redis for production)
- **Email:** Laravel Mail (SMTP: Gmail, Resend, Mailgun)
- **Storage:** Local (dev) / S3 (production)
- **Authentication:** OTP (HMAC-SHA256)
