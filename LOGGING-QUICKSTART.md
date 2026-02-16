# 🔍 Logging System - Quick Reference

## What Was Added

Comprehensive logging throughout the entire application with **27 different event types** tracked.

## ✅ Files Modified

1. **app/Services/TelegramService.php** - Sync operations, message saves, API calls
2. **app/Services/FacebookService.php** - Publish operations, text/photo/video posts
3. **app/Http/Controllers/MessageController.php** - User actions (approve, reject, delete)
4. **app/Http/Controllers/PublishController.php** - Publish actions (single & bulk)
5. **app/Http/Controllers/SettingsController.php** - Settings updates, connection tests
6. **app/Console/Commands/SyncTelegramMessages.php** - Scheduled sync
7. **app/Console/Commands/AutoPublishMessages.php** - Auto-publish

## 📊 What Gets Logged

### Every Operation
- ✅ Successful operations with context
- ❌ Errors with full stack traces
- 🔍 Debug information for troubleshooting
- ⚠️ Warnings for non-critical issues

### With Details Like:
- Timestamps
- Message IDs (both Telegram & Facebook)
- User IP addresses
- Operation counts
- Media types
- Error messages
- API responses

## 🚀 How to Use

### Interactive Log Viewer
```powershell
.\view-logs.ps1
```

**Features:**
1. Live tail (watch in real-time)
2. View today's logs
3. Filter errors only
4. View sync operations
5. View publish operations
6. View user actions
7. View console commands
8. Search by message ID
9. Today's statistics
10. Clear log file

### Manual Commands

```powershell
# Real-time monitoring
Get-Content storage/logs/laravel.log -Wait -Tail 50

# View errors
Select-String -Path storage/logs/laravel.log -Pattern "ERROR"

# View publishes
Select-String -Path storage/logs/laravel.log -Pattern "Publishing to Facebook"

# Search message ID
Select-String -Path storage/logs/laravel.log -Pattern "message_id.*5"
```

## 📋 Event Examples

### Telegram Sync
```
[2025-12-10 15:30:00] local.INFO: 🔄 Telegram Sync Started {"channel_id":"@channel","timestamp":"2025-12-10 15:30:00"}
[2025-12-10 15:30:02] local.DEBUG: 📡 Fetching Telegram Updates {"limit":50}
[2025-12-10 15:30:03] local.DEBUG: 📬 Telegram Updates Received {"count":10}
[2025-12-10 15:30:05] local.INFO: ✅ Telegram Sync Completed {"messages_synced":10,"total_updates":10}
```

### Facebook Publish
```
[2025-12-10 15:35:00] local.INFO: 📤 Publishing to Facebook {"message_id":5,"telegram_msg_id":12345,"media_type":"photo"}
[2025-12-10 15:35:02] local.DEBUG: 📷 Publishing Photo Post {"media_files":["file_123"]}
[2025-12-10 15:35:05] local.INFO: ✅ Facebook Publish Successful {"message_id":5,"facebook_post_id":"123456_789"}
```

### User Actions
```
[2025-12-10 15:40:00] local.INFO: 👤 User Initiated Sync {"ip":"192.168.1.100","user_agent":"Mozilla/5.0..."}
[2025-12-10 15:42:00] local.INFO: ✔️ Message Approved {"message_id":5,"telegram_msg_id":12345,"ip":"192.168.1.100"}
[2025-12-10 15:43:00] local.INFO: 👤 User Initiated Publish {"message_id":5,"ip":"192.168.1.100"}
```

### Errors
```
[2025-12-10 15:45:00] local.ERROR: ❌ Facebook Publish Failed {"message_id":6,"error":"Invalid access token","trace":"..."}
```

## 📈 Statistics Example

```powershell
.\view-logs.ps1
# Select option 9

📊 Today's Statistics (2025-12-10)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Syncs completed:    5
  Messages published: 12
  Messages approved:  15
  Messages rejected:  3
  Errors:             1

  Log file size:      145.67 KB
```

## 🎯 Benefits

1. **Complete Transparency** - See exactly what's happening
2. **Easy Debugging** - Track down issues quickly
3. **Audit Trail** - Know who did what and when
4. **Performance Monitoring** - Track operation timing
5. **Error Tracking** - Full stack traces for failures
6. **User Activity** - Monitor all user actions

## 🔗 Documentation

- **Full Documentation**: [`LOGGING.md`](LOGGING.md)
- **All Events Catalog**: See table in LOGGING.md
- **Debugging Tips**: Troubleshooting section in LOGGING.md
- **Log Analysis**: Examples in LOGGING.md

## ✨ Features

- **Emojis** for quick visual scanning 🔍
- **Structured JSON** for easy parsing
- **Context data** with every log
- **Log levels** (INFO, DEBUG, WARNING, ERROR)
- **Automatic rotation** (daily by Laravel)
- **Security** - No tokens/passwords logged

## 🛡️ Privacy

**Logged:**
- User IPs
- Message IDs
- Operation results
- Timing data

**NOT Logged:**
- API tokens
- Access tokens
- Full message content
- Passwords

## 📝 Log Retention

Laravel automatically rotates logs daily:
- `laravel.log` - Today
- `laravel-2025-12-09.log` - Yesterday
- `laravel-2025-12-08.log` - Day before
- etc.

Default retention: 14 days (configurable in `config/logging.php`)

---

**Everything is now logged and trackable! 🎉**
