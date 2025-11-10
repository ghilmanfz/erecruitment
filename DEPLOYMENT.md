# 🚀 Deployment Guide - E-Recruitment System

## 📋 Prerequisites

- **PHP 8.3+** with extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- **MySQL 8.0+** or MariaDB 10.3+
- **Composer 2.x**
- **Node.js 18+** & npm (untuk Vite assets)
- **Redis** (optional, untuk cache & session)
- **Supervisor** (untuk queue worker)

---

## 🔧 Step 1: Clone & Install Dependencies

```bash
# Clone repository
git clone https://github.com/yourcompany/erecruitment.git
cd erecruitment

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node dependencies & build assets
npm install
npm run build

# Set permissions (Linux/macOS)
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 🔐 Step 2: Environment Configuration

```bash
# Copy .env.example
cp .env.example .env

# Generate application key
php artisan key:generate

# Edit .env dengan production values
nano .env
```

### **Production .env Settings:**

```env
APP_NAME="PT A Recruitment"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://erecruitment.yourdomain.com

APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

LOG_LEVEL=error
LOG_STACK=daily

# Database Production
DB_CONNECTION=mysql
DB_HOST=your-db-host.com
DB_PORT=3306
DB_DATABASE=erecruitmentdb_prod
DB_USERNAME=erecruitment_user
DB_PASSWORD=your-secure-password

# Cache & Session (Redis recommended)
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=your-redis-password
REDIS_PORT=6379

# Email Production (Resend.com - 100 email/day free)
MAIL_MAILER=smtp
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=re_xxxxxxxxxxxxxxxxxxxxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="PT A Recruitment"

# Alternative: Gmail
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.gmail.com
# MAIL_PORT=587
# MAIL_USERNAME=your-email@gmail.com
# MAIL_PASSWORD=your-app-specific-password
# MAIL_ENCRYPTION=tls

# Filesystem (S3 recommended for production)
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your-aws-key
AWS_SECRET_ACCESS_KEY=your-aws-secret
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=erecruitment-cvs
AWS_USE_PATH_STYLE_ENDPOINT=false
```

---

## 💾 Step 3: Database Setup

```bash
# Run migrations
php artisan migrate --force

# Seed admin user (IMPORTANT: Ubah password di seeder!)
php artisan db:seed --class=DatabaseSeeder

# CRITICAL: Ubah password admin default!
php artisan tinker
>>> $admin = App\Models\User::where('email', 'admin@erecruitment.local')->first();
>>> $admin->update(['password' => Hash::make('YourSecurePassword123!')]);
>>> exit
```

---

## 🔥 Step 4: Optimization (Production)

```bash
# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize

# Clear old caches (jika ada)
php artisan cache:clear
php artisan view:clear
```

---

## 👷 Step 5: Queue Worker Setup (Supervisor)

### **Install Supervisor (Ubuntu/Debian):**

```bash
sudo apt-get install supervisor
```

### **Create Supervisor Config:**

```bash
sudo nano /etc/supervisor/conf.d/erecruitment-worker.conf
```

**Content:**

```ini
[program:erecruitment-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/erecruitment/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/erecruitment/storage/logs/worker.log
stopwaitsecs=3600
```

### **Start Supervisor:**

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start erecruitment-worker:*

# Check status
sudo supervisorctl status
```

---

## 🌐 Step 6: Web Server Configuration

### **Nginx Config:**

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name erecruitment.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name erecruitment.yourdomain.com;
    root /var/www/erecruitment/public;

    index index.php;

    # SSL Certificate (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/erecruitment.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/erecruitment.yourdomain.com/privkey.pem;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;

    # Max upload size (sesuaikan untuk CV)
    client_max_body_size 10M;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**Activate & Reload:**

```bash
sudo ln -s /etc/nginx/sites-available/erecruitment /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 🔒 Step 7: SSL Certificate (Let's Encrypt)

```bash
sudo apt-get install certbot python3-certbot-nginx
sudo certbot --nginx -d erecruitment.yourdomain.com
```

---

## 📊 Step 8: Monitoring & Logs

### **Laravel Logs:**

```bash
# View real-time logs
tail -f storage/logs/laravel.log

# Rotate logs (via cron)
0 0 * * * cd /var/www/erecruitment && php artisan log:clear --keep-last=7
```

### **Queue Monitoring:**

```bash
# Check queue status
php artisan queue:monitor

# Failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

---

## 🔄 Step 9: Scheduled Tasks (Cron)

```bash
sudo crontab -e -u www-data
```

**Add:**

```bash
* * * * * cd /var/www/erecruitment && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🧪 Step 10: Health Check

```bash
# Check application status
php artisan about

# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Test email
php artisan tinker
>>> Mail::raw('Test email', function($msg) { $msg->to('admin@example.com')->subject('Test'); });

# Test queue
php artisan queue:work --once
```

---

## 🔐 Security Checklist

- [ ] APP_DEBUG=false in production
- [ ] APP_KEY generated & unique
- [ ] Database credentials secured
- [ ] Admin default password changed
- [ ] SSL/TLS enabled (HTTPS)
- [ ] File permissions correct (775 storage, 755 others)
- [ ] Redis password set
- [ ] Firewall configured (only 80, 443, 22 open)
- [ ] Backup strategy implemented
- [ ] Rate limiting enabled
- [ ] CSRF protection active
- [ ] SQL injection prevention (Eloquent ORM)
- [ ] XSS prevention (Blade {{ }} escaping)

---

## 📦 Backup Strategy

```bash
# Database backup (daily cron)
0 2 * * * mysqldump -u root -p'password' erecruitmentdb_prod | gzip > /backups/db-$(date +\%Y\%m\%d).sql.gz

# Storage backup (weekly)
0 3 * * 0 tar -czf /backups/storage-$(date +\%Y\%m\%d).tar.gz /var/www/erecruitment/storage/app/private
```

---

## 🚨 Troubleshooting

### **500 Internal Server Error:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
chmod -R 775 storage bootstrap/cache
```

### **Queue not processing:**
```bash
sudo supervisorctl restart erecruitment-worker:*
php artisan queue:restart
```

### **Email not sending:**
```bash
# Test SMTP connection
php artisan tinker
>>> Mail::raw('Test', fn($msg) => $msg->to('test@example.com')->subject('Test'));

# Check .env MAIL_ settings
# Check queue worker running
```

---

## 📞 Support

- **Documentation:** [README.md](README.md)
- **Issues:** GitHub Issues
- **Email:** tech@yourcompany.com

---

**Last Updated:** 2025-11-10
**Version:** 1.0.0
