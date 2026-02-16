# Comprehensive Logging System

## 📋 Overview

The system now logs **everything** that happens, providing complete visibility into all operations, errors, and user actions. All logs are written to `storage/logs/laravel.log`.

## 🎯 What Gets Logged

### 1. **Telegram Operations**

#### Message Sync
- **🔄 Telegram Sync Started** - When sync begins
  ```json
  {
    "channel_id": "@your_channel",
    "timestamp": "2025-12-10 15:30:00"
  }
  ```

- **📡 Fetching Telegram Updates** - API call initiated
  ```json
  {
    "limit": 50
  }
  ```

- **📬 Telegram Updates Received** - API response received
  ```json
  {
    "count": 10
  }
  ```

- **💾 Saving Telegram Message** - Individual message save
  ```json
  {
    "message_id": 12345,
    "has_content": true,
    "media_type": "photo",
    "media_count": 1
  }
  ```

- **✅ Telegram Sync Completed** - Sync finished
  ```json
  {
    "messages_synced": 10,
    "total_updates": 10
  }
  ```

- **❌ Telegram API Error** - API errors
  ```json
  {
    "error": "Unauthorized"
  }
  ```

### 2. **Facebook Publishing**

#### Single Publish
- **📤 Publishing to Facebook** - Publish initiated
  ```json
  {
    "message_id": 5,
    "telegram_msg_id": 12345,
    "media_type": "photo",
    "has_content": true
  }
  ```

- **📝 Publishing Text Post** - Text-only post
- **📷 Publishing Photo Post** - Photo with caption
  ```json
  {
    "media_files": ["file_id_123"]
  }
  ```

- **✅ Facebook Publish Successful** - Success
  ```json
  {
    "message_id": 5,
    "facebook_post_id": "123456_789012"
  }
  ```

- **❌ Facebook Publish Failed** - Error occurred
  ```json
  {
    "message_id": 5,
    "error": "Invalid access token",
    "trace": "..."
  }
  ```

### 3. **User Actions**

#### Manual Sync
- **👤 User Initiated Sync**
  ```json
  {
    "ip": "192.168.1.100",
    "user_agent": "Mozilla/5.0..."
  }
  ```

#### Message Management
- **✔️ Message Approved**
  ```json
  {
    "message_id": 5,
    "telegram_msg_id": 12345,
    "ip": "192.168.1.100"
  }
  ```

- **❌ Message Rejected**
  ```json
  {
    "message_id": 6,
    "telegram_msg_id": 12346,
    "ip": "192.168.1.100"
  }
  ```

- **🗑️ Message Deleted**
  ```json
  {
    "message_id": 7,
    "telegram_msg_id": 12347,
    "ip": "192.168.1.100"
  }
  ```

#### Publishing
- **👤 User Initiated Publish**
  ```json
  {
    "message_id": 5,
    "ip": "192.168.1.100",
    "user_agent": "Mozilla/5.0..."
  }
  ```

- **👤 User Initiated Bulk Publish**
  ```json
  {
    "count": 3,
    "ip": "192.168.1.100"
  }
  ```

- **📊 Bulk Publish Completed**
  ```json
  {
    "success": 2,
    "failed": 1,
    "total": 3
  }
  ```

### 4. **Settings Changes**

- **⚙️ Settings Update Initiated**
  ```json
  {
    "ip": "192.168.1.100",
    "has_interval": true,
    "has_auto_publish": true
  }
  ```

- **✅ Settings Updated**
  ```json
  {
    "auto_publish_enabled": "1",
    "auto_publish_interval": 30
  }
  ```

### 5. **Connection Tests**

- **🧪 Testing Telegram Connection**
  ```json
  {
    "ip": "192.168.1.100"
  }
  ```

- **✅ Telegram Test Successful**
  ```json
  {
    "bot_username": "your_bot",
    "bot_id": 123456789
  }
  ```

- **❌ Telegram Test Failed**
  ```json
  {
    "error": "Invalid bot token or unauthorized",
    "code": 401
  }
  ```

### 6. **Console Commands**

#### Scheduled Sync
- **🔄 Console: Telegram Sync Started**
- **✅ Console: Telegram Sync Completed**
  ```json
  {
    "synced": 5
  }
  ```

#### Auto-Publish
- **🤖 Console: Auto-Publish Started**
- **⚠️ Console: Auto-Publish Disabled**
- **📄 Console: No Messages to Publish**
- **📤 Console: Publishing Messages**
  ```json
  {
    "count": 3
  }
  ```

- **📊 Console: Auto-Publish Completed**
  ```json
  {
    "success": 2,
    "failed": 1,
    "total": 3
  }
  ```

## 📂 Log Levels

### INFO (Blue) 🔵
Normal operations, successful actions, status updates
- Sync started/completed
- Messages published
- Settings updated
- User actions

### DEBUG (Gray) ⚪
Detailed debugging information
- API calls
- Message saves
- Post type detection

### WARNING (Yellow) 🟡
Non-critical issues
- Test failures with dummy credentials
- Auto-publish disabled
- Missing configuration

### ERROR (Red) 🔴
Critical failures
- API errors
- Publish failures
- Database errors
- Exception traces

## 🔍 How to Monitor Logs

### Real-Time Monitoring
```powershell
# Watch logs in real-time
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

### Filter Specific Events
```powershell
# Only show errors
Select-String -Path storage/logs/laravel.log -Pattern "ERROR"

# Only show publishes
Select-String -Path storage/logs/laravel.log -Pattern "Publishing to Facebook"

# Show today's logs
Select-String -Path storage/logs/laravel.log -Pattern (Get-Date -Format "yyyy-MM-dd")
```

### Search by Message ID
```powershell
Select-String -Path storage/logs/laravel.log -Pattern "message_id.*5"
```

### Count Events
```powershell
# Count successful publishes today
$today = Get-Date -Format "yyyy-MM-dd"
(Select-String -Path storage/logs/laravel.log -Pattern "$today.*Facebook Publish Successful").Count
```

## 📊 Log Analysis Examples

### Daily Summary
```powershell
# Get stats for today
$today = Get-Date -Format "yyyy-MM-dd"
$logs = Get-Content storage/logs/laravel.log | Select-String $today

# Count operations
$syncs = ($logs | Select-String "Telegram Sync Completed").Count
$publishes = ($logs | Select-String "Facebook Publish Successful").Count
$errors = ($logs | Select-String "ERROR").Count

Write-Host "Today's Activity:"
Write-Host "  Syncs: $syncs"
Write-Host "  Publishes: $publishes"
Write-Host "  Errors: $errors"
```

### Find Failed Publishes
```powershell
Select-String -Path storage/logs/laravel.log -Pattern "Facebook Publish Failed" -Context 2,5
```

### User Activity
```powershell
# See what a specific IP did
Select-String -Path storage/logs/laravel.log -Pattern "192.168.1.100"
```

## 🎨 Log Format

Each log entry includes:
- **Timestamp** - Exact date and time
- **Level** - INFO, DEBUG, WARNING, ERROR
- **Emoji** - Visual identifier for quick scanning
- **Message** - Clear description of what happened
- **Context** - JSON data with details

Example:
```
[2025-12-10 15:30:45] local.INFO: 📤 Publishing to Facebook {"message_id":5,"telegram_msg_id":12345,"media_type":"photo","has_content":true}
```

## 🛠️ Debugging Tips

### Problem: Messages not syncing
Look for:
- "Telegram Sync Started"
- "Fetching Telegram Updates"
- Any ERROR entries
- API response counts

### Problem: Publish failures
Look for:
- "Publishing to Facebook"
- "Facebook Publish Failed"
- Error messages and traces
- Media file issues

### Problem: Auto-publish not working
Look for:
- "Console: Auto-Publish Started"
- "Auto-Publish Disabled"
- "No Messages to Publish"
- Publish results

## 📈 Performance Monitoring

Track operation timing:
```powershell
# Find long-running operations
Select-String -Path storage/logs/laravel.log -Pattern "Telegram Sync Started" -Context 0,10 |
  ForEach-Object {
    $start = $_.Line
    $end = $_.Context.PostContext | Where-Object {$_ -match "Sync Completed"}
    if ($end) {
      Write-Host "Sync found - check duration in context"
    }
  }
```

## 🧹 Log Rotation

Laravel automatically rotates logs daily. Old logs are saved as:
- `laravel-2025-12-09.log`
- `laravel-2025-12-08.log`
- etc.

To change rotation settings, edit `config/logging.php`:
```php
'daily' => [
    'driver' => 'daily',
    'path' => storage_path('logs/laravel.log'),
    'level' => env('LOG_LEVEL', 'debug'),
    'days' => 14, // Keep logs for 14 days
],
```

## 🔐 Privacy & Security

**Important**: Logs may contain:
- IP addresses
- User agents
- Telegram message IDs
- Facebook post IDs

**NOT logged** (for security):
- API tokens
- Access tokens
- Full message content (only presence/length)

Keep logs secure and don't commit them to version control!

## 📝 Custom Log Messages

To add your own logs:
```php
use Illuminate\Support\Facades\Log;

// Info level (normal operations)
Log::info('🎉 Custom Event', [
    'key' => 'value',
    'count' => 5
]);

// Debug level (development details)
Log::debug('🔍 Debug Info', ['data' => $data]);

// Warning level (non-critical issues)
Log::warning('⚠️ Warning', ['reason' => 'something odd']);

// Error level (failures)
Log::error('❌ Error Occurred', [
    'error' => $e->getMessage(),
    'trace' => $e->getTraceAsString()
]);
```

## ✅ Complete Event Catalog

| Event | Emoji | Level | Trigger |
|-------|-------|-------|---------|
| Telegram Sync Started | 🔄 | INFO | Manual or scheduled sync |
| Fetching Telegram Updates | 📡 | DEBUG | API call initiated |
| Telegram Updates Received | 📬 | DEBUG | API response |
| Saving Telegram Message | 💾 | DEBUG | Message save |
| Telegram Sync Completed | ✅ | INFO | Sync finished |
| Telegram API Error | ❌ | ERROR | API failure |
| Publishing to Facebook | 📤 | INFO | Publish initiated |
| Publishing Text Post | 📝 | DEBUG | Text post type |
| Publishing Photo Post | 📷 | DEBUG | Photo post type |
| Facebook Publish Successful | ✅ | INFO | Success |
| Facebook Publish Failed | ❌ | ERROR | Failure |
| User Initiated Sync | 👤 | INFO | Sync button clicked |
| Message Approved | ✔️ | INFO | Approve action |
| Message Rejected | ❌ | INFO | Reject action |
| Message Deleted | 🗑️ | INFO | Delete action |
| User Initiated Publish | 👤 | INFO | Publish button |
| User Initiated Bulk Publish | 👤 | INFO | Bulk action |
| Bulk Publish Completed | 📊 | INFO | Bulk finished |
| Settings Update Initiated | ⚙️ | INFO | Settings form |
| Settings Updated | ✅ | INFO | Save completed |
| Testing Telegram Connection | 🧪 | INFO | Test button |
| Telegram Test Successful | ✅ | INFO | Test passed |
| Telegram Test Failed | ❌ | WARNING | Test failed |
| Console: Telegram Sync Started | 🔄 | INFO | Cron job |
| Console: Telegram Sync Completed | ✅ | INFO | Cron finished |
| Console: Auto-Publish Started | 🤖 | INFO | Cron job |
| Console: Auto-Publish Disabled | ⚠️ | INFO | Setting off |
| Console: No Messages to Publish | 📄 | INFO | Queue empty |
| Console: Publishing Messages | 📤 | INFO | Publishing |
| Console: Auto-Publish Completed | 📊 | INFO | Batch finished |

---

**🎯 Result**: Complete transparency into system operations with searchable, structured logs!
