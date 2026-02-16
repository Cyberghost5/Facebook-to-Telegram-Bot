# Facebook-Telegram Bot Dashboard

A comprehensive Laravel-based dashboard for automatically publishing messages from a Telegram channel to a Facebook page. Features include manual approval, auto-publishing, media support (photos/videos), and detailed analytics.

## Features

✨ **Core Features:**
- 📱 Sync messages from Telegram channels
- ✅ Manual approval/rejection workflow
- 🤖 Automatic publishing to Facebook
- 📊 Comprehensive analytics dashboard
- 🖼️ Support for photos and videos
- 📈 Real-time statistics and charts
- 🎯 Bulk operations (approve, reject, publish)
- ⚙️ Configurable auto-publish settings
- 📝 Publish history and logs
- 🔍 **Complete logging system** - Track every operation, error, and user action

## Requirements

- PHP 8.2 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Composer
- Laragon (or any PHP development environment)
- Telegram Bot Token
- Facebook Page Access Token

## Installation

### 1. Clone/Setup Project

The project is already in `c:\laragon\www\fbtgbot`

### 2. Install Dependencies

```bash
cd c:\laragon\www\fbtgbot
composer install
```

### 3. Environment Configuration

Copy the example environment file:
```bash
copy .env.example .env
```

Edit `.env` file and configure:

```env
APP_NAME="FB-TG Bot Dashboard"
APP_URL=http://localhost/fbtgbot/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fbtgbot
DB_USERNAME=root
DB_PASSWORD=

# Telegram Configuration
TELEGRAM_BOT_TOKEN=your_telegram_bot_token_here
TELEGRAM_CHANNEL_ID=@your_channel_username_or_id

# Facebook Configuration
FACEBOOK_APP_ID=your_facebook_app_id
FACEBOOK_APP_SECRET=your_facebook_app_secret
FACEBOOK_PAGE_ID=your_facebook_page_id
FACEBOOK_PAGE_ACCESS_TOKEN=your_page_access_token

# Auto-publish Configuration
AUTO_PUBLISH_ENABLED=false
AUTO_PUBLISH_INTERVAL=30
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Create Database

Create a new database named `fbtgbot` in MySQL:
```sql
CREATE DATABASE fbtgbot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Create Storage Directories

```bash
php artisan storage:link
```

## Getting API Credentials

### Telegram Bot Token

1. Open Telegram and search for **@BotFather**
2. Send `/newbot` command
3. Follow the prompts to create your bot
4. Copy the bot token provided
5. Add your bot as an admin to your channel
6. Get your channel ID (use @userinfobot or check channel info)

### Facebook Page Access Token

1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create a new app or select existing app
3. Add "Facebook Login" product
4. Go to Tools > Graph API Explorer
5. Select your app and get User Token
6. Generate Page Access Token for your page
7. Copy Page ID and Access Token

**Important:** For production, generate a long-lived token (60 days or never expires).

## Usage

### Starting the Application

#### Using Laragon:
1. Start Laragon
2. Navigate to `http://localhost/fbtgbot/public`

#### Using PHP Built-in Server:
```bash
php -S localhost:8000 -t public
```
Navigate to `http://localhost:8000`

### Basic Workflow

1. **Sync Messages**: Click "Sync Telegram" button to fetch latest messages
2. **Review Messages**: Go to "Messages" page to see all synced messages
3. **Approve/Reject**: Review and approve messages you want to publish
4. **Publish**: 
   - Manual: Click "Publish" on individual messages or use bulk publish
   - Auto: Enable auto-publish in settings for automatic publishing

### Setting Up Auto-Publish

1. Go to **Settings** page
2. Check "Enable Auto-Publish"
3. Set check interval (default: 30 minutes)
4. Save settings
5. Run the scheduler:

```bash
php artisan schedule:work
```

Or set up a cron job:
```bash
* * * * * cd c:\laragon\www\fbtgbot && php artisan schedule:run >> /dev/null 2>&1
```

### Manual Commands

Sync Telegram messages manually:
```bash
php artisan telegram:sync
```

Auto-publish approved messages:
```bash
php artisan publish:auto
```

## Dashboard Features

### Main Dashboard
- Total messages count
- Pending, approved, published, rejected counts
- Success rate percentage
- Activity charts (last 7 days)
- Recent messages list

### Messages Page
- Grid view of all messages
- Filter by status and media type
- Search functionality
- Bulk actions (approve, reject, publish)
- Individual message actions

### Message Details
- Full message content
- Media preview (photos/videos)
- Publish history
- Quick actions sidebar
- Auto-publish toggle

### Publish Queue
- View all approved messages ready to publish
- Bulk publish all
- Individual publish actions

### Analytics
- Messages by status (pie chart)
- Messages by media type (pie chart)
- Publish success rate
- Hourly distribution (bar chart)
- Recent publish activity log

### Settings
- Auto-publish configuration
- API credentials view
- Connection testing
- System status

## File Structure

```
fbtgbot/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── SyncTelegramMessages.php
│   │       └── AutoPublishMessages.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php
│   │       ├── MessageController.php
│   │       ├── PublishController.php
│   │       └── SettingsController.php
│   ├── Models/
│   │   ├── TelegramMessage.php
│   │   ├── PublishLog.php
│   │   └── Setting.php
│   └── Services/
│       ├── TelegramService.php
│       └── FacebookService.php
├── database/
│   └── migrations/
│       ├── create_telegram_messages_table.php
│       ├── create_publish_logs_table.php
│       └── create_settings_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       ├── dashboard/
│       ├── messages/
│       ├── publish/
│       └── settings/
├── routes/
│   └── web.php
└── config/
    ├── app.php
    ├── database.php
    └── services.php
```

## Troubleshooting

### Logging & Monitoring

**View all system activity:**

The application logs everything that happens. Use the interactive log viewer:

```powershell
.\view-logs.ps1
```

Or manually check logs:
```powershell
# View live logs
Get-Content storage/logs/laravel.log -Wait -Tail 50

# View today's errors
Select-String -Path storage/logs/laravel.log -Pattern "ERROR"
```

**See detailed logging documentation:** [`LOGGING.md`](LOGGING.md)

### Common Issues

**1. Composer not found**
- Make sure Laragon is running
- Use full path: `C:\laragon\bin\composer\composer.bat install`

**2. Database connection error**
- Verify MySQL is running in Laragon
- Check database credentials in `.env`
- Ensure database `fbtgbot` exists

**3. Telegram sync not working**
- Verify bot token is correct
- Ensure bot is admin in the channel
- Check channel ID format (@username or numeric ID)

**4. Facebook publish fails**
- Verify page access token is valid
- Check token hasn't expired
- Ensure token has proper permissions (`pages_manage_posts`, `pages_read_engagement`)

**5. Media files not showing**
- Check storage directory permissions
- Run `php artisan storage:link`

## API Endpoints

### Web Routes
- `GET /` - Dashboard
- `GET /messages` - Messages list
- `GET /messages/{id}` - Message details
- `POST /messages/sync` - Sync from Telegram
- `POST /messages/{id}/approve` - Approve message
- `POST /messages/{id}/reject` - Reject message
- `POST /publish/{id}` - Publish single message
- `GET /publish/queue` - View publish queue
- `GET /analytics` - Analytics page
- `GET /settings` - Settings page

## Security Notes

- Never commit `.env` file to version control
- Use long-lived Facebook tokens for production
- Secure your bot token - don't share publicly
- Run in HTTPS in production environment
- Regularly rotate access tokens

## Performance Tips

- Use queue workers for large media files
- Enable caching for better performance
- Optimize database with indexes (already included)
- Use CDN for static assets in production

## Future Enhancements

- [ ] Scheduled posting
- [ ] Multiple Facebook pages support
- [ ] Multiple Telegram channels
- [ ] Post editing capability
- [ ] Instagram integration
- [ ] Twitter/X integration
- [ ] Content filters and moderation
- [ ] User authentication system
- [ ] API endpoints for external integration

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review Laravel documentation: https://laravel.com/docs
3. Telegram Bot API: https://core.telegram.org/bots/api
4. Facebook Graph API: https://developers.facebook.com/docs/graph-api

## License

MIT License - feel free to use and modify for your needs.

## Credits

Built with:
- Laravel 11
- Tailwind CSS
- Chart.js
- Font Awesome
- Guzzle HTTP Client

---

**Happy Publishing! 🚀**
#   F a c e b o o k - t o - T e l e g r a m - B o t  
 