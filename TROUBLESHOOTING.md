# 🔧 Troubleshooting Guide

Common issues and solutions for the FB-TG Bot Dashboard.

## 🚨 Installation Issues

### ❌ "Composer not found"
**Problem:** Running `composer install` shows "composer is not recognized"

**Solution:**
```bash
# Use full path in Laragon
C:\laragon\bin\composer\composer.bat install

# Or add to PATH temporarily
set PATH=%PATH%;C:\laragon\bin\composer
composer install
```

### ❌ "PHP not found"
**Problem:** `php -v` doesn't work

**Solution:**
```bash
# Use full path
C:\laragon\bin\php\php-8.3\php.exe -v

# Or start Laragon and use its terminal
```

### ❌ "Class not found" errors
**Problem:** Getting "Class 'App\Something' not found"

**Solution:**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

## 💾 Database Issues

### ❌ "Database connection failed"
**Problem:** Can't connect to MySQL

**Solutions:**
1. **Check MySQL is running:**
   - Open Laragon
   - Ensure MySQL service is started (green)

2. **Verify credentials in `.env`:**
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fbtgbot
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Create database:**
   ```sql
   CREATE DATABASE fbtgbot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### ❌ "SQLSTATE[42000]: Syntax error"
**Problem:** Migration fails with SQL syntax error

**Solution:**
```bash
# Ensure you're using MySQL 5.7+ or MariaDB 10.3+
mysql --version

# Drop and recreate database
DROP DATABASE IF EXISTS fbtgbot;
CREATE DATABASE fbtgbot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Run migrations again
php artisan migrate:fresh
```

### ❌ "Base table or view not found"
**Problem:** Tables don't exist

**Solution:**
```bash
# Run migrations
php artisan migrate

# If migrations already ran, reset
php artisan migrate:fresh

# With seeding
php artisan migrate:fresh --seed
```

## 📱 Telegram Integration Issues

### ❌ "No messages synced"
**Problem:** `telegram:sync` runs but finds 0 messages

**Solutions:**

1. **Check bot token:**
   ```env
   TELEGRAM_BOT_TOKEN=123456:ABC-DEF...  # Must be exact
   ```

2. **Verify channel ID format:**
   ```env
   # With @ symbol
   TELEGRAM_CHANNEL_ID=@yourchannel
   
   # Or numeric ID
   TELEGRAM_CHANNEL_ID=-1001234567890
   ```

3. **Ensure bot is admin:**
   - Go to your Telegram channel
   - Settings → Administrators
   - Add your bot as admin
   - Grant "Post Messages" permission

4. **Check channel has messages:**
   - Channel must have at least one message
   - Bot can only see messages posted AFTER it was added as admin

### ❌ "Telegram API error: Unauthorized"
**Problem:** Bot token is invalid

**Solution:**
1. Get new token from @BotFather
2. Send `/token` to @BotFather
3. Copy the ENTIRE token
4. Update `.env` file
5. Clear config: `php artisan config:clear`

### ❌ "getUpdates returns empty array"
**Problem:** No updates from Telegram

**Solutions:**

**Option 1: Use channel posts method**
The current implementation uses `getUpdates`. For better channel support:

```php
// In TelegramService.php, modify fetchChannelMessages()
public function fetchChannelMessages(int $limit = 50): array
{
    // Use channel history method instead
    $response = $this->client->post('/getUpdates', [
        'json' => [
            'allowed_updates' => ['channel_post']
        ]
    ]);
    // ... rest of code
}
```

**Option 2: Test manually**
```bash
# Test API directly
curl "https://api.telegram.org/bot{YOUR_TOKEN}/getMe"
curl "https://api.telegram.org/bot{YOUR_TOKEN}/getUpdates"
```

## 📘 Facebook Integration Issues

### ❌ "Facebook publish fails"
**Problem:** Getting errors when publishing to Facebook

**Solutions:**

1. **Check token expiration:**
   - Tokens expire after 60 days by default
   - Generate long-lived token in Graph API Explorer
   - Update `FACEBOOK_PAGE_ACCESS_TOKEN` in `.env`

2. **Verify permissions:**
   Required permissions:
   - `pages_manage_posts`
   - `pages_read_engagement`
   - `pages_show_list`

3. **Test token:**
   - Go to: https://developers.facebook.com/tools/debug/accesstoken
   - Paste your token
   - Check expiration and permissions

4. **Verify Page ID:**
   ```bash
   # Get your page ID
   curl "https://graph.facebook.com/v18.0/me/accounts?access_token={USER_TOKEN}"
   ```

### ❌ "Error validating access token"
**Problem:** Token is invalid or expired

**Solution:**
1. Go to Graph API Explorer
2. Select your app
3. Get User Access Token
4. Exchange for Page Access Token
5. Click "Extend Access Token" for long-lived token
6. Update `.env`

### ❌ "Unsupported post request"
**Problem:** Can't post to page

**Solution:**
- Ensure you're using PAGE access token, not USER token
- Verify page ID is correct
- Check app review status if in production

### ❌ "Media upload fails"
**Problem:** Photos/videos don't upload

**Solutions:**

1. **Check file size:**
   - Photos: Max 4MB
   - Videos: Max 1GB

2. **Verify file path:**
   ```bash
   # Ensure storage directory exists
   mkdir -p storage/app/public/telegram
   
   # Set permissions (Windows)
   icacls storage /grant Users:F /T
   ```

3. **Test with small file:**
   - Try uploading a text-only post first
   - Then try with small photo

## ⚙️ Application Issues

### ❌ "Route not found"
**Problem:** Getting 404 errors

**Solution:**
```bash
# Clear route cache
php artisan route:clear

# View all routes
php artisan route:list

# Check web.php exists
dir routes\web.php
```

### ❌ "View not found"
**Problem:** Blade template errors

**Solution:**
```bash
# Clear view cache
php artisan view:clear

# Check views exist
dir resources\views\dashboard\index.blade.php

# Recreate views cache
php artisan view:cache
```

### ❌ "App key not set"
**Problem:** Application key missing

**Solution:**
```bash
php artisan key:generate
```

### ❌ "Storage directory not writable"
**Problem:** Can't write to storage

**Solution (Windows):**
```bash
# Set permissions
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T

# Or manually:
# Right-click storage folder → Properties → Security
# Edit → Add → Everyone → Full Control
```

## 🎨 UI/Display Issues

### ❌ "Page is blank"
**Problem:** White screen, no errors

**Solutions:**

1. **Check PHP errors:**
   ```env
   APP_DEBUG=true
   ```

2. **Check browser console:**
   - Open DevTools (F12)
   - Look for JavaScript errors
   - Check Network tab for failed requests

3. **Verify assets:**
   - Tailwind CDN loading?
   - Chart.js loading?
   - Font Awesome loading?

### ❌ "Charts not showing"
**Problem:** Analytics page charts don't display

**Solution:**
```html
<!-- Ensure Chart.js is loaded in layout -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Check for JavaScript errors in console -->
```

### ❌ "Icons not showing"
**Problem:** Font Awesome icons missing

**Solution:**
```html
<!-- Verify CDN link in layout -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
```

## 🔄 Auto-Publish Issues

### ❌ "Auto-publish not working"
**Problem:** Messages not publishing automatically

**Solutions:**

1. **Check setting is enabled:**
   - Go to Settings page
   - Ensure "Enable Auto-Publish" is checked
   - Verify interval is set

2. **Verify messages are marked:**
   - Messages must have `auto_publish = true`
   - Messages must be `status = 'approved'`

3. **Run scheduler manually:**
   ```bash
   # Test the command
   php artisan publish:auto
   
   # Run scheduler continuously
   php artisan schedule:work
   ```

4. **Check cron/scheduler:**
   - Scheduler must be running: `php artisan schedule:work`
   - Or set up Windows Task Scheduler

### ❌ "Scheduler not running"
**Problem:** Tasks not executing

**Solution:**
```bash
# Option 1: Keep this running in terminal
php artisan schedule:work

# Option 2: Windows Task Scheduler
# Task: php.exe
# Arguments: C:\laragon\www\fbtgbot\artisan schedule:run
# Repeat: Every 1 minute
```

## 🐛 General Debugging

### Enable Debug Mode
```env
APP_DEBUG=true
APP_ENV=local
```

### Check Logs
```bash
# View latest logs
type storage\logs\laravel.log

# Or in Laravel
tail -f storage/logs/laravel.log
```

### Clear All Caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
```

### Reset Everything
```bash
# Nuclear option - fresh start
php artisan migrate:fresh --seed
php artisan config:clear
php artisan cache:clear
composer dump-autoload
```

## 🆘 Still Having Issues?

### Check These:

1. **PHP Version:**
   ```bash
   php -v  # Must be 8.2+
   ```

2. **Required Extensions:**
   ```bash
   php -m  # Check for: pdo_mysql, openssl, json, curl, mbstring
   ```

3. **Composer Version:**
   ```bash
   composer --version
   ```

4. **Database Connection:**
   ```bash
   php artisan tinker
   >>> DB::connection()->getPdo();
   ```

5. **File Permissions:**
   - `storage/` must be writable
   - `bootstrap/cache/` must be writable

### Test Individual Components:

**Test Telegram:**
```bash
php artisan tinker
>>> $service = app(\App\Services\TelegramService::class);
>>> $messages = $service->fetchChannelMessages(1);
>>> dd($messages);
```

**Test Facebook:**
```bash
php artisan tinker
>>> $service = app(\App\Services\FacebookService::class);
>>> $message = \App\Models\TelegramMessage::first();
>>> $result = $service->publishMessage($message);
>>> dd($result);
```

**Test Database:**
```bash
php artisan tinker
>>> \App\Models\TelegramMessage::count();
>>> \App\Models\Setting::all();
```

## 📞 Getting Help

If you're still stuck:

1. Check error logs: `storage/logs/laravel.log`
2. Enable debug mode: `APP_DEBUG=true`
3. Check browser console for JavaScript errors
4. Review this guide again carefully
5. Check Laravel documentation: https://laravel.com/docs
6. Verify API credentials are correct

## 🎯 Quick Diagnostic Checklist

Run through this checklist:

- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] MySQL running
- [ ] Database `fbtgbot` exists
- [ ] Migrations ran successfully
- [ ] `.env` file configured
- [ ] Telegram bot token is valid
- [ ] Bot is admin in channel
- [ ] Facebook token is valid and not expired
- [ ] Facebook token has correct permissions
- [ ] `php artisan serve` works or Laragon running
- [ ] Can access http://localhost:8000
- [ ] No errors in `storage/logs/laravel.log`

If all checked ✅ and still issues, review specific section above.

---

**Most issues are due to:**
1. Invalid API credentials (90%)
2. Database not created (5%)
3. Permissions issues (3%)
4. Missing dependencies (2%)
