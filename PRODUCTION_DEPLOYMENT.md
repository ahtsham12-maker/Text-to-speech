# 🚀 Production Deployment Guide

## ✅ Production Build Complete!

Your app is now optimized for: **https://voiceflow-texttospeech.com**

---

## 📦 Files Ready for Deployment

### ✅ Optimized Assets Built:
```
public/build/
├── manifest.json (0.31 kB)
├── assets/
    ├── app-C7Ha-HF-.css (85.52 kB → 15.47 kB gzipped)
    └── app-Y-Jw8-vJ.js (141.50 kB → 50.36 kB gzipped)
```

### ✅ Laravel Optimized:
- ✅ Config cached
- ✅ Routes cached
- ✅ Views cached
- ✅ Production mode enabled
- ✅ Debug mode disabled

---

## 📋 Files to Upload to Server

### Complete Upload (First Time):
Upload **entire project** to your server at: `/var/www/voiceflow-texttospeech.com/` (or your hosting path)

**Exclude these folders** (they should NOT be uploaded):
- ❌ `node_modules/`
- ❌ `.git/`
- ❌ `storage/logs/*.log`
- ❌ `storage/framework/cache/*`
- ❌ `storage/framework/sessions/*`
- ❌ `storage/framework/views/*`

### Important Folders to Keep:
- ✅ `vendor/` (Composer packages - already installed locally)
- ✅ `public/build/` (Production assets - just built)
- ✅ `storage/` (directory structure)
- ✅ All Laravel files

---

## 🔧 Server Setup Checklist

### Step 1: Upload Files

**Via FTP/SFTP:**
Upload the entire project to your server.

**Via Git (Recommended):**
```bash
# On your server
cd /var/www/
git clone your-repo-url voiceflow-texttospeech.com
cd voiceflow-texttospeech.com
```

### Step 2: Server Configuration

**Create `.env` file on server:**
```bash
# On server, copy your local .env or create new one
cp .env.example .env
nano .env
```

**Production `.env` Settings:**
```env
APP_NAME=VoiceFlow
APP_ENV=production
APP_KEY=base64:xC34DA1SSExdtA0o2KoKTBXUlNZ+N501tANz0Ea5Lfc=
APP_DEBUG=false
APP_URL=https://voiceflow-texttospeech.com

# Database (update with your server details)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voiceflow_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Optional: Fallback API key (remove if not needed)
GOOGLE_CLOUD_API_KEY=

# Mail (for password resets)
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@voiceflow-texttospeech.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Step 3: Install Dependencies (On Server)

```bash
# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# Don't need npm on server since build/ folder is already uploaded
```

### Step 4: Set Permissions

```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/voiceflow-texttospeech.com

# Set permissions
sudo find /var/www/voiceflow-texttospeech.com -type f -exec chmod 644 {} \;
sudo find /var/www/voiceflow-texttospeech.com -type d -exec chmod 755 {} \;

# Storage and cache need write permissions
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Step 5: Database & Migrations

```bash
# Run migrations
php artisan migrate --force

# Create storage link
php artisan storage:link
```

### Step 6: Optimize for Production

```bash
# Cache everything
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear any dev caches
php artisan optimize
```

---

## 🌐 Web Server Configuration

### For Apache (.htaccess already included)

**Create Virtual Host:**
```apache
<VirtualHost *:80>
    ServerName voiceflow-texttospeech.com
    ServerAlias www.voiceflow-texttospeech.com
    DocumentRoot /var/www/voiceflow-texttospeech.com/public

    <Directory /var/www/voiceflow-texttospeech.com/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/voiceflow-error.log
    CustomLog ${APACHE_LOG_DIR}/voiceflow-access.log combined
</VirtualHost>

# Redirect to HTTPS
<VirtualHost *:443>
    ServerName voiceflow-texttospeech.com
    ServerAlias www.voiceflow-texttospeech.com
    DocumentRoot /var/www/voiceflow-texttospeech.com/public

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/voiceflow-texttospeech.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/voiceflow-texttospeech.com/privkey.pem

    <Directory /var/www/voiceflow-texttospeech.com/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### For Nginx

```nginx
server {
    listen 80;
    server_name voiceflow-texttospeech.com www.voiceflow-texttospeech.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name voiceflow-texttospeech.com www.voiceflow-texttospeech.com;
    root /var/www/voiceflow-texttospeech.com/public;

    ssl_certificate /etc/letsencrypt/live/voiceflow-texttospeech.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/voiceflow-texttospeech.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 🔒 SSL Certificate (Let's Encrypt - FREE)

```bash
# Install Certbot
sudo apt-get update
sudo apt-get install certbot python3-certbot-apache  # For Apache
# OR
sudo apt-get install certbot python3-certbot-nginx   # For Nginx

# Get SSL Certificate
sudo certbot --apache -d voiceflow-texttospeech.com -d www.voiceflow-texttospeech.com
# OR
sudo certbot --nginx -d voiceflow-texttospeech.com -d www.voiceflow-texttospeech.com

# Auto-renewal (add to crontab)
sudo crontab -e
# Add:
0 12 * * * /usr/bin/certbot renew --quiet
```

---

## 📂 Deployment Structure

```
/var/www/voiceflow-texttospeech.com/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/          ← Web root (point domain here)
│   ├── build/       ← Production assets
│   ├── storage/     ← Symlink to storage/app/public
│   ├── index.php
│   ├── favicon.svg
│   └── ...
├── resources/
├── routes/
├── storage/
│   └── app/
│       └── public/
│           └── audio/  ← Generated MP3 files
├── vendor/
├── .env             ← Production config
└── ...
```

---

## 🚀 Quick Deployment Script

**Create `deploy.sh` on your server:**
```bash
#!/bin/bash

cd /var/www/voiceflow-texttospeech.com

# Put app in maintenance mode
php artisan down

# Pull latest code (if using git)
git pull origin main

# Install/update dependencies
composer install --optimize-autoloader --no-dev

# Run migrations
php artisan migrate --force

# Clear and cache everything
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Bring app back up
php artisan up

echo "✅ Deployment complete!"
```

Make it executable:
```bash
chmod +x deploy.sh
```

---

## 📤 Files to Copy to Server

### Method 1: Copy Entire Project (Simplest)

**Copy everything EXCEPT:**
- ❌ `node_modules/`
- ❌ `.git/` (if exists)
- ❌ `storage/logs/*.log`
- ❌ `tests/`
- ✅ **INCLUDE** `public/build/` folder

### Method 2: Selective Copy (Faster Updates)

**For updates, only copy changed files:**
```
app/
config/
database/migrations/
public/build/          ← Always copy on rebuild
resources/views/
routes/
vendor/               ← Copy if composer.json changed
.env                  ← Update manually
```

---

## 🔐 Security Checklist

### ✅ Before Going Live:

- [x] `APP_ENV=production`
- [x] `APP_DEBUG=false`
- [x] `APP_URL=https://voiceflow-texttospeech.com`
- [ ] Strong `DB_PASSWORD`
- [ ] SSL certificate installed
- [ ] Firewall configured
- [ ] File permissions set correctly
- [ ] `.env` file not publicly accessible
- [ ] Error logging enabled
- [ ] Backup strategy in place

---

## 📊 Post-Deployment Checklist

### After Uploading:

1. **Test Homepage:**
   - Visit: https://voiceflow-texttospeech.com
   - Should load with full CSS/JS

2. **Test Registration:**
   - Register new account
   - Verify email works (if configured)

3. **Test API Settings:**
   - Configure Google Cloud API key
   - Test the key
   - Verify encryption works

4. **Test TTS Generation:**
   - Enter text
   - Select languages
   - Generate speech
   - Verify audio plays in browser
   - Test download

5. **Check Logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

6. **Monitor Performance:**
   - Page load speed
   - Audio generation time
   - Database queries

---

## 🗂️ Database Setup on Server

### Create Database:
```sql
CREATE DATABASE voiceflow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'voiceflow_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON voiceflow_db.* TO 'voiceflow_user'@'localhost';
FLUSH PRIVILEGES;
```

### Update `.env`:
```env
DB_DATABASE=voiceflow_db
DB_USERNAME=voiceflow_user
DB_PASSWORD=strong_password_here
```

### Run Migrations:
```bash
php artisan migrate --force
```

---

## 📝 robots.txt (Already in public/)

Create/Update `public/robots.txt`:
```
User-agent: *
Allow: /
Disallow: /admin
Disallow: /api-settings

Sitemap: https://voiceflow-texttospeech.com/sitemap.xml
```

---

## 🔍 SEO - Sitemap (Optional)

**Install package:**
```bash
composer require spatie/laravel-sitemap
```

**Generate sitemap:**
```bash
php artisan sitemap:generate
```

---

## 💰 Google AdSense Integration

### After Site is Live:

1. **Apply to AdSense:**
   - https://www.google.com/adsense
   - Submit: voiceflow-texttospeech.com

2. **Replace Ad Placeholders:**
   Edit `resources/views/home.blade.php`
   
   Find:
   ```html
   <div class="bg-gray-100 ...">
       <p>Advertisement Space - 728x90</p>
   </div>
   ```
   
   Replace with your AdSense code:
   ```html
   <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXX"></script>
   <ins class="adsbygoogle"
        style="display:block"
        data-ad-client="ca-pub-XXXXXXX"
        data-ad-slot="XXXXXXX"
        data-ad-format="auto"></ins>
   <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
   </script>
   ```

3. **Rebuild and Redeploy:**
   ```bash
   npm run build
   # Upload new public/build/ folder
   ```

---

## 📈 Google Analytics

Add to `resources/views/home.blade.php` in `<head>`:
```html
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

---

## 🔄 Quick Update Process

**When you make changes:**

1. **Make changes locally**
2. **Test locally** (localhost:8000)
3. **Build assets:**
   ```bash
   npm run build
   ```
4. **Upload only changed files:**
   - Views: `resources/views/`
   - Controllers: `app/Http/Controllers/`
   - Assets: `public/build/`
5. **On server, clear caches:**
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 🐛 Troubleshooting

### CSS/JS Not Loading:
```bash
# Check if build folder exists
ls -la public/build/

# Verify permissions
chmod -R 755 public/build/

# Clear browser cache
Ctrl + F5
```

### Database Connection Error:
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check .env settings
cat .env | grep DB_
```

### Storage Link Missing:
```bash
# Recreate storage link
php artisan storage:link

# Verify
ls -la public/storage
```

### Permission Errors:
```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 📊 Monitoring

### Error Logging:
```bash
# Watch logs in real-time
tail -f storage/logs/laravel.log

# Last 100 lines
tail -n 100 storage/logs/laravel.log
```

### Performance:
- Monitor server resources (CPU, RAM, Disk)
- Check audio file storage growth
- Set up log rotation
- Monitor database size

---

## 🔄 Backup Strategy

### Automated Backups:

**Database:**
```bash
# Daily database backup
0 2 * * * mysqldump -u username -ppassword voiceflow_db > /backups/db_$(date +\%Y\%m\%d).sql
```

**Files:**
```bash
# Weekly file backup
0 3 * * 0 tar -czf /backups/files_$(date +\%Y\%m\%d).tar.gz /var/www/voiceflow-texttospeech.com/
```

**Audio Cleanup (Optional):**
```bash
# Delete audio files older than 7 days
0 4 * * * find /var/www/voiceflow-texttospeech.com/storage/app/public/audio/ -type f -mtime +7 -delete
```

---

## 📋 Pre-Launch Final Checklist

### Configuration:
- [x] `.env` set to production
- [x] `APP_DEBUG=false`
- [x] Database configured
- [x] Assets built (`npm run build`)
- [x] Caches optimized
- [ ] SSL certificate installed
- [ ] Email configured (for password resets)

### Testing:
- [ ] Homepage loads with CSS/JS
- [ ] Registration works
- [ ] Login works
- [ ] API Settings saves/tests keys
- [ ] TTS generates audio
- [ ] Audio plays in browser
- [ ] Downloads work
- [ ] All links work
- [ ] Forms submit correctly

### Security:
- [ ] HTTPS enforced
- [ ] .env not accessible
- [ ] File permissions set
- [ ] Database user has limited privileges
- [ ] Error messages don't expose sensitive data

### SEO:
- [ ] Meta tags in place
- [ ] Sitemap created
- [ ] robots.txt configured
- [ ] Google Analytics installed
- [ ] Page titles optimized

### Monetization:
- [ ] AdSense account approved
- [ ] Ad codes replaced
- [ ] Ad placements tested
- [ ] Revenue tracking setup

---

## 🎯 What to Upload

### Full File List:
```
voiceflow-texttospeech.com/
├── .env                       ← Create on server
├── app/                       ← Upload all
├── artisan                    ← Upload
├── bootstrap/                 ← Upload all
├── composer.json              ← Upload
├── composer.lock              ← Upload
├── config/                    ← Upload all
├── database/                  ← Upload all
├── public/                    ← Upload all (including build/)
│   ├── build/                 ← IMPORTANT: Production assets
│   ├── favicon.svg            ← Your icon
│   ├── favicon.ico            ← Fallback
│   ├── index.php              ← Entry point
│   └── ...
├── resources/                 ← Upload all
├── routes/                    ← Upload all
├── storage/                   ← Upload structure (not logs)
│   └── app/
│       └── public/
│           └── audio/         ← Create empty directory
└── vendor/                    ← Run composer install on server
```

**Size:** ~50-100 MB (without node_modules)

---

## 🚀 Go Live!

### Final Steps:

1. **Upload files to server**
2. **Configure `.env` with production settings**
3. **Run `composer install --no-dev`**
4. **Run `php artisan migrate --force`**
5. **Run `php artisan storage:link`**
6. **Run optimization commands**
7. **Set file permissions**
8. **Configure web server**
9. **Install SSL certificate**
10. **Test everything**
11. **🎉 Launch!**

---

## 📞 Support After Launch

### Monitor:
- Check logs daily
- Monitor disk space (audio files)
- Track user registrations
- Monitor API errors
- Check AdSense revenue

### Maintain:
- Update Laravel packages monthly
- Rotate logs
- Clean old audio files
- Backup database weekly
- Monitor security advisories

---

## 🎊 You're Ready!

Your production build is complete and optimized for:
- ✅ **URL:** https://voiceflow-texttospeech.com
- ✅ **Environment:** Production
- ✅ **Debug:** Disabled
- ✅ **Assets:** Built and optimized
- ✅ **Caches:** Optimized

**Upload the files and go live!** 🚀

---

**Need help? Check the logs or contact your hosting provider.**

*Good luck with your launch! 🎉*

