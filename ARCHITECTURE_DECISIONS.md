# Keputusan Arsitektur & Asumsi

## Stack Teknis

### Laravel 11 + PHP 8.3
**Keputusan:** Gunakan Laravel 11 dengan PHP 8.3
**Alasan Positif:**
- Fitur terbaru: typed properties, readonly classes, improved error handling
- Performance lebih baik (JIT compiler PHP 8.x)
- Security patches terkini
- Ecosystem matang (Filament v3 support)

**Alasan Negatif:**
- Hosting shared mungkin belum support PHP 8.3
- Breaking changes dari Laravel 10 (migrasi existing code)
- Library pihak ketiga mungkin belum compatible

**Sebab-Akibat:**
- Jika hosting tidak support → perlu VPS/cloud (cost naik)
- Dependency modern → kode lebih maintainable tapi vendor lock-in ke versi tertentu

---

### Auth OTP Tanpa Password
**Keputusan:** Implementasi OTP-only authentication (passwordless)
**Alasan Positif:**
- UX lebih baik untuk kandidat (tidak perlu ingat password)
- Mengurangi attack surface (no password breach)
- Sesuai tren modern (magic link alternative)

**Alasan Negatif:**
- Dependency pada email delivery (jika email gagal, user tidak bisa login)
- Potensi abuse jika tidak ada rate limiting ketat
- Tidak cocok untuk user yang akses email jarang

**Sebab-Akibat:**
- HARUS implementasi rate limiting ketat (5 percobaan/5 menit)
- Perlu monitoring email delivery (logging)
- Fallback: admin bisa manual verify user jika email bermasalah

**Mitigasi Risiko:**
- Rate limit IP + email kombinasi
- OTP expiry 5 menit (balance security vs UX)
- Max attempts = 5 (prevent brute force, tapi cukup untuk typo)
- Single-use OTP (prevent replay attack)
- Hash OTP di database (jika DB breach, attacker tidak dapat plaintext OTP)

---

### Filament v3 untuk Admin Panel
**Keputusan:** Pakai Filament v3 sebagai admin panel
**Alasan Positif:**
- Rapid development (Resource auto-generate CRUD)
- Built-in: filter, search, pagination, actions, bulk actions
- Integrasi seamless dengan Eloquent
- Customizable (Blade components, custom pages)
- Role & permission ready (Spatie integration)

**Alasan Negatif:**
- Learning curve untuk customize
- Overhead jika hanya butuh admin sederhana (overkill)
- Versi major update bisa breaking

**Sebab-Akibat:**
- Development 3x lebih cepat vs custom admin
- Tapi jika butuh UI sangat custom → perlu effort lebih
- Lock-in ke Filament ecosystem (migrasi ke framework lain susah)

---

### Database: MySQL vs PostgreSQL
**Keputusan:** Gunakan **PostgreSQL** (recommended) dengan fallback MySQL
**Alasan PostgreSQL:**
- JSON query lebih powerful (screening_answers di application)
- JSONB indexing untuk performance
- Full-text search built-in (cari kandidat by skill)
- Better concurrency handling (MVCC)
- Open-source murni (no Oracle licensing concern)

**Alasan MySQL:**
- Lebih umum di shared hosting
- Ecosystem lebih luas (cPanel, Laragon default)
- Syntax lebih familiar untuk developer junior

**Sebab-Akibat:**
- PostgreSQL → butuh setup di server (VPS), tapi future-proof
- MySQL → easier deployment, tapi limited JSON features
- **Solusi:** Code agnostic (gunakan Eloquent abstraction, avoid raw query specific DB)

---

### Queue: Database vs Redis
**Keputusan:** Database queue untuk MVP, Redis untuk production
**Alasan Database Queue (MVP):**
- Zero config (otomatis ada setelah migration)
- Cukup untuk low-medium traffic (<100 job/menit)
- Tidak perlu service tambahan (Redis daemon)

**Alasan Redis (Production):**
- Performance jauh lebih baik (in-memory)
- Support Horizon (monitoring queue visual)
- Failed job retry lebih reliable
- Atomic operations untuk distributed lock

**Sebab-Akibat:**
- Start dengan database queue → deploy cepat
- Jika lambat (notifikasi delay >30 detik) → migrasi ke Redis
- **Hybrid:** Email via Redis (prioritas tinggi), log audit via database (boleh delay)

---

### Email: SMTP vs Resend vs Mailgun
**Keputusan:** Resend sebagai primary, SMTP sebagai fallback
**Alasan Resend:**
- Modern API (RESTful, rate limit jelas)
- Free tier 3000 email/bulan (cukup untuk startup)
- Deliverability tinggi (reputation management by Resend)
- Tracking bawaan (open, click, bounce)

**Alasan SMTP (Fallback):**
- Compatible dengan semua provider (Gmail, Mailtrap, Postmark)
- No vendor lock-in

**Sebab-Akibat:**
- Config di .env: `MAIL_MAILER=smtp` atau `resend`
- Jika Resend quota habis → switch ke SMTP provider berbayar (Mailgun, Postmark)
- **Penting:** Template email harus HTML + plain text (spam filter)

---

### WhatsApp: Meta Cloud API vs Third-party Gateway
**Keputusan:** Meta WhatsApp Cloud API (official)
**Alasan Positif:**
- Official (tidak melanggar ToS WhatsApp)
- Free tier 1000 conversation/bulan
- Business API features (template messages, quick replies)
- Reliable (direct dari Meta)

**Alasan Negatif:**
- Setup kompleks (verifikasi bisnis, webhook)
- Template harus di-approve Meta (2-3 hari)
- Rate limit ketat (80 msg/detik per phone number)

**Alasan Tolak Third-party (Fonnte, WA Gateway):**
- Melanggar ToS WhatsApp (bisa banned)
- Tidak reliable (sering down)
- Security risk (pesan lewat third-party server)

**Sebab-Akibat:**
- Perlu setup awal 1-2 hari (daftar Meta Business, verifikasi)
- Template message → user experience lebih rigid, tapi compliance
- **Mitigasi:** Sediakan contoh template + panduan approval di README

---

### Storage CV: S3 vs Local Disk
**Keputusan:** S3-compatible (default), local disk untuk development
**Alasan S3:**
- Scalable (tidak makan disk server)
- CDN ready (CloudFront)
- Backup otomatis (versioning)
- Presigned URL (akses temporary, secure)

**Alasan Local Disk:**
- Zero cost
- Simpler untuk development/testing
- No external dependency

**Sebab-Akibat:**
- Production HARUS S3 (atau compatible: Wasabi, Backblaze B2, DigitalOcean Spaces)
- **Security critical:** Private ACL + presigned URL expiry 10 menit (prevent link sharing)
- Development: `storage/app/private/cvs` dengan symlink protection

---

### Validation: Form Request vs Manual
**Keputusan:** Form Request untuk semua input
**Alasan Positif:**
- Separation of concern (validation logic terpisah dari controller)
- Reusable (bisa dipanggil dari mana saja)
- Auto return 422 dengan error message
- Type-safe (IDE autocomplete)

**Alasan Negatif:**
- Boilerplate code (file lebih banyak)

**Sebab-Akibat:**
- Maintainability tinggi (ganti validation rule cukup di 1 file)
- Contoh: `StoreApplicationRequest` untuk apply job

---

### Rate Limiting Strategy
**Keputusan:** Multi-layer rate limiting
**Layer 1 - Global:** 60 request/menit per IP (prevent DDOS)
**Layer 2 - OTP Request:** 3 request/5 menit per email (prevent spam)
**Layer 3 - OTP Verify:** 5 attempts per OTP code (prevent brute force)
**Layer 4 - Apply Job:** 5 aplikasi/hari per user (prevent spam aplikasi)

**Alasan:**
- Defense in depth (jika 1 layer bypass, masih ada layer lain)
- Balance antara security vs legitimate user experience

**Sebab-Akibat:**
- Legitimate user mungkin kena limit (misal typo email 4x)
- **Mitigasi:** Error message jelas + countdown timer di UI

---

### Logging & Audit Strategy
**Keputusan:** 
- Application log: Monolog (daily rotation, 14 hari retention)
- Audit trail: Database table `audit_logs` (permanent, bisa diexport)
- Notification log: Database table `notification_logs` (troubleshooting)

**Alasan Pisah Storage:**
- Application log → troubleshooting bug (developer)
- Audit log → compliance, legal evidence (HR, management)
- Notification log → monitoring delivery rate (SRE)

**PII Handling:**
- JANGAN log OTP code, password (jika nanti ditambah admin password)
- Mask email: `us****@example.com`
- Mask phone: `+6281*****789`

**Sebab-Akibat:**
- GDPR/privacy compliance
- Jika DB breach → attacker tidak dapat credential
- Storage requirement tinggi → perlu log rotation & archiving

---

### Timezone & Locale
**Keputusan:** Asia/Jakarta (WIB) + Locale Indonesia
**Alasan:**
- User Indonesia (kandidat & HR)
- Interview schedule harus jelas (hindari timezone confusion)
- Date format Indonesia: "Senin, 11 November 2024 14.30 WIB"

**Sebab-Akibat:**
- Semua Carbon::now() otomatis WIB
- Database timestamp disimpan UTC (Laravel default) → ditampilkan WIB
- **Penting:** Email & WhatsApp HARUS display waktu WIB + label "WIB"

---

### Deployment Strategy
**Keputusan:** Containerized (Docker) + PaaS ready
**Support:**
- Docker + docker-compose (local development & VPS)
- Railway/Render (PaaS, auto-deploy dari Git)
- Vercel (frontend jika nanti dipisah) + Neon PostgreSQL

**Alasan:**
- Portability (dev-prod parity)
- Scalability (horizontal scaling di PaaS)
- No vendor lock-in (bisa pindah cloud)

**Dockerfile Strategy:**
- Multi-stage build (composer install di build stage, production slim)
- Non-root user (security)
- Health check endpoint `/health`

---

## Keputusan Database Schema

### OTP Storage
**Keputusan:** Hash OTP dengan HMAC-SHA256
```php
hash_hmac('sha256', $otp_code, config('app.key'));
```

**Alasan:**
- Jika DB breach → attacker tidak dapat plaintext OTP
- HMAC lebih aman dari MD5/SHA1 (salt otomatis dari app key)
- Cukup cepat untuk verification (<1ms)

**Trade-off:**
- Tidak bisa "lihat OTP" jika user lupa → HARUS kirim ulang (ini justru fitur security)

---

### Application Status Enum
**Keputusan:** String enum, bukan integer
**Status:** `pending`, `screening`, `interview_scheduled`, `interview_done`, `accepted`, `rejected`

**Alasan String:**
- Readable di database (query langsung paham)
- Self-documenting (tidak perlu lookup table)
- Laravel Enum support (PHP 8.1+)

**Alasan Tolak Integer:**
- Magic number (1=pending, 2=screening → butuh lookup)
- Sulit debugging

---

### Notification Logs Schema
**Keputusan:** Polymorphic relation + JSON payload
```
notification_logs:
- notifiable_type (User/Application)
- notifiable_id
- channel (email/whatsapp)
- payload (JSON: template data)
- status (queued/sent/failed)
- error_message (untuk retry/debug)
```

**Alasan:**
- Flexible (bisa log notif untuk model apapun)
- Debugging mudah (lihat exact payload yang dikirim)
- Retry logic (jika failed, ada data untuk resend)

---

## Security Decisions

### File Upload Protection
**Layers:**
1. Extension whitelist: `['pdf']`
2. MIME type check: `mimes:pdf` + `mimetypes:application/pdf`
3. File size limit: 5MB (balance quality vs bandwidth)
4. Storage: Private disk (tidak langsung accessible via URL)
5. Download: Signed URL (expiry 10 menit) atau controller dengan authorization

**Kenapa TIDAK pakai antivirus scan:**
- ClamAV membutuhkan resource besar (RAM 1GB+)
- Untuk MVP, extension + MIME check cukup
- **TODO Production:** Integrasikan ClamAV atau VirusTotal API untuk file >1MB

---

### CSRF Protection
**Keputusan:** Default Laravel CSRF (enabled)
**Exceptions:** API endpoint (jika nanti ditambah mobile app)

**Alasan:**
- Laravel auto-generate token untuk form
- Blade `@csrf` directive otomatis inject
- Protect dari form replay attack

---

### Mass Assignment Protection
**Keputusan:** Whitelist approach (`$fillable`) untuk semua model
**Contoh:**
```php
class Application extends Model {
    protected $fillable = ['user_id', 'job_id', 'status', 'screening_answers'];
    // role, created_by TIDAK fillable → harus explicit assign
}
```

**Alasan:**
- Prevent privilege escalation (user tidak bisa set `role=admin` via form)
- Explicit better than implicit

---

## Performance Decisions

### Eager Loading Strategy
**Keputusan:** Eager load relasi di Resource/Controller
```php
Application::with(['user', 'job', 'notes.author'])->paginate(20);
```

**Alasan:**
- Prevent N+1 query (1 query utama + 1 query per relasi, bukan per row)
- Filament by default sudah handle, tapi tetap eksplisit di custom query

---

### Index Strategy
**Keputusan:**
- Unique: `users.email`, `otp_codes.code_hash`
- Index: `applications.status`, `applications.job_id`, `otp_codes.expires_at`, `notification_logs.status`

**Alasan:**
- Filter by status → query cepat (HR lihat "pending" saja)
- OTP cleanup (delete expired) → index `expires_at` untuk WHERE clause

---

## Testing Strategy

### Pest vs PHPUnit
**Keputusan:** Pest (Laravel 11 default)
**Alasan:**
- Syntax lebih clean (readable)
- Expectation API (chainable)
- Compatible dengan PHPUnit assertion

**Coverage Target:**
- Unit test: Service classes (OtpService, NotificationService) → 80%+
- Feature test: Flow end-to-end (register→apply) → semua happy path + edge case
- **TIDAK test:** Eloquent getter/setter (trivial), Filament Resource (UI test mahal)

---

## Monitoring & Observability

### Error Tracking
**Keputusan:** Log ke `storage/logs/laravel.log` + Sentry (opsional production)
**Channel:**
- `stack` (default): daily log file
- `slack` (opsional): critical error alert

**Alasan:**
- Local dev: cukup file log
- Production: Sentry untuk aggregate error + alert

---

### Queue Monitoring
**Keputusan:** Horizon (jika pakai Redis), artisan queue:work (jika database)
**Monitoring:**
- Failed jobs table (Laravel default)
- Notification logs (custom)

**Alert:**
- Jika failed job >10 dalam 1 jam → Slack notification

---

## Scalability Roadmap

### Current (MVP): Single server
- Laravel app + MySQL/PostgreSQL + Redis (opsional)
- Queue worker (1 process, 3 concurrent job)
- Support ~100 concurrent user, ~1000 aplikasi/hari

### Phase 2: Horizontal scale
- Load balancer (Nginx) + multiple app server
- Redis untuk session (shared antar server)
- Database connection pooling (PgBouncer)

### Phase 3: Microservice (jika perlu)
- Notification service terpisah (handle Email + WA)
- File processing service (antivirus scan, PDF preview)

---

## Compliance & Legal

### GDPR/Privacy (jika kandidat Eropa)
- Right to access: Endpoint export data user
- Right to delete: Soft delete user + anonymize aplikasi
- Data retention: CV disimpan 6 bulan setelah aplikasi closed

**Untuk Indonesia:**
- Belum ada UU perlindungan data komprehensif (RUU PDP masih draft)
- Best practice: Ikuti GDPR sebagai baseline

---

## Konklusi Keputusan Kritis

| Aspek | Keputusan | Trade-off | Mitigasi |
|-------|-----------|-----------|----------|
| Auth | OTP only | Email dependency | Rate limit + monitoring |
| Admin | Filament v3 | Learning curve | Dokumentasi + training |
| DB | PostgreSQL | Setup kompleks | Docker compose include PostgreSQL |
| Queue | Database → Redis | Initial performance lower | Monitor, migrasi bertahap |
| Email | Resend | Vendor lock-in | SMTP fallback |
| WhatsApp | Meta Cloud API | Setup 2-3 hari | Template pre-approved di README |
| Storage | S3 | Cost | Free tier (AWS/Backblaze) cukup untuk startup |
| Timezone | Asia/Jakarta | Hardcoded | Acceptable untuk PT Indonesia |

