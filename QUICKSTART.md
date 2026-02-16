# Quick Start Guide

## Initial Setup (Run Once)

1. **Run the setup script:**
   ```bash
   setup.bat
   ```

2. **Create the database:**
   - Open phpMyAdmin or MySQL client
   - Create database: `fbtgbot`

3. **Configure environment:**
   - Edit `.env` file
   - Add your Telegram bot token
   - Add your Facebook credentials

4. **Run migrations:**
   ```bash
   php artisan migrate
   ```

## Running the Application

### Option 1: Using PHP Built-in Server
```bash
php -S localhost:8000 -t public
```
Then visit: http://localhost:8000

### Option 2: Using Laragon
Just start Laragon and visit: http://localhost/fbtgbot/public

## Scheduler (for Auto-Publish)

Keep this running in a separate terminal:
```bash
php artisan schedule:work
```

## Quick Commands

Sync Telegram messages:
```bash
php artisan telegram:sync
```

Auto-publish approved messages:
```bash
php artisan publish:auto
```

Clear cache:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Default Workflow

1. Click "Sync Telegram" in dashboard
2. Go to "Messages" page
3. Review and approve messages
4. Go to "Publish Queue"
5. Click "Publish" on approved messages

## Enable Auto-Publishing

1. Go to Settings
2. Enable "Auto-Publish"
3. Set interval (default: 30 min)
4. Run scheduler: `php artisan schedule:work`
