# ✅ Production Readiness Checklist

## 🔐 Security

- [ ] **APP_DEBUG=false** in `.env`
- [ ] **APP_KEY** generated & unique (`php artisan key:generate`)
- [ ] **Admin password** changed from default
- [ ] **Database credentials** secured (strong password, limited privileges)
- [ ] **SSL/TLS certificate** installed (HTTPS enforced)
- [ ] **File permissions** correct:
  - `storage/` → 775 (writable by web server)
  - `bootstrap/cache/` → 775
  - All other files → 644
  - Directories → 755
- [ ] **Redis password** set (if using Redis)
- [ ] **Firewall** configured (only ports 80, 443, 22 open)
- [ ] **Rate limiting** enabled (OTP: 3/5min per email, 10/10min per IP)
- [ ] **CSRF protection** active (Laravel default)
- [ ] **File upload** validation strict (PDF only, max 5MB, sanitized filename)
- [ ] **SQL injection** prevented (using Eloquent ORM)
- [ ] **XSS prevention** active (Blade `{{ }}` escaping)
- [ ] **Debug log OTP** removed from `OtpService.php`
- [ ] **Private storage** configured (`storage/app/private` for CVs)

---

## 📧 Email Configuration

- [ ] **MAIL_MAILER** set to `smtp` (not `log`)
- [ ] **SMTP credentials** configured:
  - Gmail: App-specific password generated
  - Resend: API key obtained (free 100 email/day)
  - Mailgun/SendGrid: API key configured
- [ ] **MAIL_FROM_ADDRESS** set to valid domain email
- [ ] **MAIL_FROM_NAME** set to "PT A Recruitment"
- [ ] **Test email** sent successfully:
  ```bash
  php artisan tinker
  >>> Mail::raw('Test', fn($m) => $m->to('admin@example.com')->subject('Test'));
  ```
- [ ] **OTP email** template reviewed (check `OtpCodeNotification.php`)
- [ ] **Queue worker** running for async email sending

---

## 🗄️ Database

- [ ] **Production database** created
- [ ] **Migrations** run successfully (`php artisan migrate --force`)
- [ ] **Seeders** executed (admin user created)
- [ ] **Database backups** configured (daily mysqldump cron)
- [ ] **Connection pooling** enabled (if using connection pooler)
- [ ] **Indexes** verified (check query performance)
- [ ] **Foreign keys** constraints active

---

## 🚀 Performance

- [ ] **Config cached** (`php artisan config:cache`)
- [ ] **Routes cached** (`php artisan route:cache`)
- [ ] **Views cached** (`php artisan view:cache`)
- [ ] **Autoloader optimized** (`composer dump-autoload --optimize`)
- [ ] **Vite assets** built for production (`npm run build`)
- [ ] **OPcache** enabled in PHP (`opcache.enable=1`)
- [ ] **Redis** configured for cache & session (if available)
- [ ] **CDN** configured for static assets (optional)
- [ ] **Gzip compression** enabled in Nginx/Apache
- [ ] **HTTP/2** enabled in web server

---

## 👷 Queue Worker

- [ ] **Supervisor** installed & configured
- [ ] **Queue worker** running:
  ```bash
  sudo supervisorctl status erecruitment-worker
  ```
- [ ] **Worker logs** accessible (`storage/logs/worker.log`)
- [ ] **Failed jobs** table exists (`queue_failed_jobs`)
- [ ] **Queue monitoring** setup (optional: Laravel Horizon)
- [ ] **Queue retry** strategy configured (`--tries=3 --timeout=90`)

---

## 🌐 Web Server

- [ ] **Nginx/Apache** configured with Laravel public root
- [ ] **PHP-FPM** running (check `php -v` = 8.3+)
- [ ] **Rewrite rules** active (`try_files` for Laravel routing)
- [ ] **Max upload size** increased (10MB for CV uploads):
  - Nginx: `client_max_body_size 10M;`
  - PHP: `upload_max_filesize=10M`, `post_max_size=10M`
- [ ] **Security headers** configured:
  ```nginx
  add_header X-Frame-Options "SAMEORIGIN";
  add_header X-Content-Type-Options "nosniff";
  add_header X-XSS-Protection "1; mode=block";
  ```
- [ ] **SSL redirect** configured (HTTP → HTTPS)

---

## 📊 Monitoring & Logging

- [ ] **Laravel logs** rotated (daily, keep 7 days)
- [ ] **Error tracking** setup (optional: Sentry, Bugsnag)
- [ ] **Uptime monitoring** configured (optional: UptimeRobot, Pingdom)
- [ ] **Application metrics** tracked (optional: New Relic, DataDog)
- [ ] **Queue monitoring** active (`php artisan queue:monitor`)
- [ ] **Disk space** alerts configured (storage/logs, storage/app)

---

## 🔄 Scheduled Tasks

- [ ] **Cron job** configured for Laravel scheduler:
  ```bash
  * * * * * cd /var/www/erecruitment && php artisan schedule:run >> /dev/null 2>&1
  ```
- [ ] **Log cleanup** scheduled (weekly):
  ```bash
  0 0 * * 0 php artisan log:clear --keep-last=7
  ```
- [ ] **OTP cleanup** scheduled (daily):
  ```bash
  0 1 * * * php artisan model:prune --model=App\\Models\\OtpCode
  ```

---

## 🧪 Testing

- [ ] **OTP login** flow tested end-to-end
- [ ] **Job application** flow tested (CV upload, screening questions)
- [ ] **Admin panel** accessible (`/admin`)
- [ ] **Status transitions** working (pending → screening → interview → accepted/rejected)
- [ ] **Email notifications** received in production inbox
- [ ] **Rate limiting** tested (3 OTP requests max per 5 min)
- [ ] **File download** tested (CV download dari admin panel)
- [ ] **Mobile responsive** checked (login, job listing, apply form)
- [ ] **Cross-browser** tested (Chrome, Firefox, Safari, Edge)

---

## 📦 Backup & Recovery

- [ ] **Database backup** automated (daily mysqldump):
  ```bash
  0 2 * * * mysqldump -u root -p'password' erecruitmentdb | gzip > /backups/db-$(date +\%Y\%m\%d).sql.gz
  ```
- [ ] **Storage backup** automated (weekly tar):
  ```bash
  0 3 * * 0 tar -czf /backups/storage-$(date +\%Y\%m\%d).tar.gz /var/www/erecruitment/storage/app/private
  ```
- [ ] **Backup retention** policy defined (keep 30 days)
- [ ] **Recovery test** performed (restore from backup & verify)
- [ ] **Off-site backup** configured (S3, Google Cloud Storage)

---

## 📝 Documentation

- [ ] **README.md** updated with:
  - Project overview
  - Features list
  - Installation guide
  - Environment variables documentation
- [ ] **DEPLOYMENT.md** reviewed & tested
- [ ] **API documentation** generated (if REST API exists)
- [ ] **Admin user guide** written (for HR team)
- [ ] **Troubleshooting guide** created (common errors & fixes)

---

## 🔧 Environment Variables (Production)

**Critical .env settings review:**

```env
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://erecruitment.yourdomain.com

# Locale
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

# Database (production credentials)
DB_CONNECTION=mysql
DB_HOST=production-db-host
DB_DATABASE=erecruitmentdb_prod
DB_USERNAME=erecruitment_user
DB_PASSWORD=<SECURE_PASSWORD>

# Cache & Session (Redis recommended)
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Email (production SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=re_xxxxxxxxxxxx
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="PT A Recruitment"

# Filesystem (S3 for production)
FILESYSTEM_DISK=s3
AWS_BUCKET=erecruitment-cvs
AWS_REGION=ap-southeast-1

# Logging
LOG_LEVEL=error
LOG_STACK=daily
```

---

## 🚨 Pre-Launch Final Check

**30 minutes before go-live:**

1. [ ] All tests passing (`php artisan test`)
2. [ ] Database seeded with admin user
3. [ ] Admin password changed from default
4. [ ] Email notification working (send test OTP)
5. [ ] Queue worker running (`supervisorctl status`)
6. [ ] SSL certificate valid (check browser lock icon)
7. [ ] Caches cleared & rebuilt:
   ```bash
   php artisan config:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
8. [ ] Disk space sufficient (min 10GB free)
9. [ ] Backup tested & verified
10. [ ] Team notified (admin panel credentials shared securely)

---

## ✅ Launch Day

- [ ] Monitor logs real-time (`tail -f storage/logs/laravel.log`)
- [ ] Monitor queue (`php artisan queue:monitor`)
- [ ] Monitor server resources (CPU, RAM, disk)
- [ ] Test critical flows:
  - [ ] OTP login
  - [ ] Job application submission
  - [ ] Admin review application
  - [ ] Status transition (pending → screening)
- [ ] Announce launch to team & stakeholders

---

## 📞 Emergency Contacts

**If issues arise during launch:**

- **Tech Lead:** [Name] - [Phone] - [Email]
- **DevOps:** [Name] - [Phone] - [Email]
- **Database Admin:** [Name] - [Phone] - [Email]

---

## 🎉 Post-Launch

- [ ] Monitor error rates (first 24 hours)
- [ ] Collect user feedback (HR team)
- [ ] Review performance metrics (response time, query time)
- [ ] Plan iteration 2 (WhatsApp notifications, advanced features)

---

**Prepared by:** Development Team  
**Last Updated:** 2025-11-10  
**Version:** 1.0.0
