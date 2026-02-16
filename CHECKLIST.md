# Pre-Flight Checklist ✈️

Before you can run the FB-TG Bot Dashboard, make sure you have everything ready!

## ✅ Prerequisites Checklist

### 1. System Requirements
- [ ] PHP 8.2 or higher installed
- [ ] MySQL/MariaDB installed and running
- [ ] Composer installed
- [ ] Laragon running (or alternative PHP server)

### 2. Telegram Setup
- [ ] Created a Telegram bot via @BotFather
- [ ] Obtained bot token (format: `123456:ABC-DEF...`)
- [ ] Added bot as admin to your channel
- [ ] Know your channel ID (e.g., `@channelname` or numeric ID)
- [ ] Channel has some messages to sync

### 3. Facebook Setup
- [ ] Have a Facebook Page you manage
- [ ] Created a Facebook App at developers.facebook.com
- [ ] Obtained App ID
- [ ] Obtained App Secret
- [ ] Generated Page Access Token with these permissions:
  - [ ] `pages_manage_posts`
  - [ ] `pages_read_engagement`
  - [ ] `pages_show_list`
- [ ] Know your Page ID
- [ ] Token is long-lived (recommended for production)

### 4. Database Setup
- [ ] MySQL/MariaDB is running
- [ ] Created database named `fbtgbot`
- [ ] Know database username (default: root)
- [ ] Know database password (if any)

## 🚀 Installation Steps

### Step 1: Run Setup Script
```bash
cd c:\laragon\www\fbtgbot
setup.bat
```

**What it does:**
- Checks PHP installation
- Installs Composer dependencies
- Creates .env file from example
- Generates application key
- Creates storage directories

### Step 2: Configure Environment
Edit `.env` file:
```env
TELEGRAM_BOT_TOKEN=your_actual_token_here
TELEGRAM_CHANNEL_ID=@your_channel_or_id
FACEBOOK_PAGE_ID=your_page_id
FACEBOOK_PAGE_ACCESS_TOKEN=your_long_token_here
```

### Step 3: Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### Step 4: Test Connection
Start the server:
```bash
php -S localhost:8000 -t public
```

Visit: http://localhost:8000

### Step 5: Test Integrations
1. Go to Settings page
2. Click "Test" button for Telegram
3. Click "Test" button for Facebook
4. Both should show success ✅

## 🧪 Quick Test

### Test Telegram Sync
```bash
php artisan telegram:sync
```
**Expected Result:** Should fetch messages from your channel

### Test Dashboard
1. Visit http://localhost:8000
2. Click "Sync Telegram" button
3. Go to Messages page
4. You should see synced messages

### Test Manual Publish
1. Approve a message
2. Go to Publish Queue
3. Click "Publish" on the message
4. Check your Facebook page - post should appear!

## ❓ Troubleshooting

### Issue: "Composer not found"
**Solution:** 
```bash
# Use full path
C:\laragon\bin\composer\composer.bat install
```

### Issue: "Database connection failed"
**Solution:**
- Verify MySQL is running in Laragon
- Check DB credentials in .env
- Ensure database `fbtgbot` exists

### Issue: "Telegram sync returns no messages"
**Solution:**
- Verify bot token is correct
- Ensure bot is admin in channel
- Check if channel has messages
- Try getting channel updates manually

### Issue: "Facebook publish fails"
**Solution:**
- Check token expiration
- Verify token permissions
- Ensure Page ID is correct
- Test token in Graph API Explorer

### Issue: "Class not found" errors
**Solution:**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

## 📋 Final Checklist

Before going live:
- [ ] All tests pass
- [ ] Telegram sync works
- [ ] Manual publish works
- [ ] Dashboard displays correctly
- [ ] Analytics show data
- [ ] Settings page accessible
- [ ] Auto-publish configured (if needed)
- [ ] Scheduler running (if using auto-publish)

## 🎉 You're Ready!

If all checkboxes are checked, you're ready to use the dashboard!

**Default Workflow:**
1. Sync messages from Telegram
2. Review in Messages page
3. Approve ones you want to publish
4. Publish manually or enable auto-publish
5. Monitor in Analytics

## 📞 Need Help?

- Check README.md for full documentation
- Read QUICKSTART.md for quick commands
- Review PROJECT_SUMMARY.md for technical details
- Check Laravel docs: https://laravel.com/docs
- Telegram Bot API: https://core.telegram.org/bots/api
- Facebook Graph API: https://developers.facebook.com/docs/graph-api

---

**Good luck! 🚀**
