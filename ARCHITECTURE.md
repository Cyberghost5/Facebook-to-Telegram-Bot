# System Architecture & Flow Diagrams

## 📐 System Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                    FB-TG Bot Dashboard                          │
│                     (Laravel Application)                        │
└─────────────────────────────────────────────────────────────────┘
                              │
            ┌─────────────────┼─────────────────┐
            │                 │                 │
            ▼                 ▼                 ▼
    ┌──────────────┐  ┌──────────────┐  ┌──────────────┐
    │   Frontend   │  │   Backend    │  │   Database   │
    │  (Blade/JS)  │  │ (Controllers)│  │   (MySQL)    │
    └──────────────┘  └──────────────┘  └──────────────┘
            │                 │                 │
            │         ┌───────┴───────┐        │
            │         │               │        │
            │         ▼               ▼        │
            │  ┌──────────┐    ┌──────────┐   │
            │  │Telegram  │    │Facebook  │   │
            │  │ Service  │    │ Service  │   │
            │  └──────────┘    └──────────┘   │
            │         │               │        │
            └─────────┼───────────────┼────────┘
                      │               │
                      ▼               ▼
              ┌──────────┐    ┌──────────┐
              │Telegram  │    │Facebook  │
              │   API    │    │   API    │
              └──────────┘    └──────────┘
```

## 🔄 Data Flow Diagram

### 1. Message Sync Flow (Telegram → Database)

```
┌─────────────┐
│  Telegram   │
│   Channel   │
└──────┬──────┘
       │
       │ Messages posted
       ▼
┌─────────────┐
│  Telegram   │
│   Bot API   │
└──────┬──────┘
       │
       │ API Request (getUpdates)
       ▼
┌─────────────────┐
│ TelegramService │ ← php artisan telegram:sync
│  (PHP Service)  │   (Every 5 minutes)
└──────┬──────────┘
       │
       │ Parse & Extract
       │ - Content
       │ - Media files
       │ - Date/Views
       ▼
┌─────────────────┐
│  TelegramMessage│
│     Model       │
└──────┬──────────┘
       │
       │ Save to database
       ▼
┌─────────────────┐
│   MySQL DB      │
│telegram_messages│
│   (status:      │
│    pending)     │
└─────────────────┘
```

### 2. Manual Publish Flow (Database → Facebook)

```
┌─────────────────┐
│   Dashboard     │
│   (Web UI)      │
└──────┬──────────┘
       │
       │ Admin reviews messages
       ▼
┌─────────────────┐
│   Approve       │
│   Message       │ ← Click "Approve" button
└──────┬──────────┘
       │
       │ status = 'approved'
       ▼
┌─────────────────┐
│  Publish Queue  │
│   (Web Page)    │
└──────┬──────────┘
       │
       │ Admin clicks "Publish"
       ▼
┌─────────────────┐
│PublishController│
│  (PHP)          │
└──────┬──────────┘
       │
       │ Call FacebookService
       ▼
┌─────────────────┐
│ FacebookService │
│  (PHP Service)  │
└──────┬──────────┘
       │
       ├─── Text Post? ───────►┌────────────┐
       │                       │POST to     │
       ├─── Photo? ──────────►│/feed       │
       │                       │/photos     │
       └─── Video? ──────────►│/videos     │
                               └──────┬─────┘
                                      │
                                      ▼
                               ┌─────────────┐
                               │  Facebook   │
                               │  Graph API  │
                               └──────┬──────┘
                                      │
                                      │ Post created
                                      ▼
                               ┌─────────────┐
                               │  Facebook   │
                               │    Page     │
                               └─────────────┘
                                      │
                                      │ Log result
                                      ▼
                               ┌─────────────┐
                               │ PublishLog  │
                               │  (success/  │
                               │   failed)   │
                               └─────────────┘
```

### 3. Auto-Publish Flow (Scheduled)

```
┌─────────────────┐
│  Task Scheduler │ ← php artisan schedule:work
│  (Laravel)      │   (runs continuously)
└──────┬──────────┘
       │
       │ Every 30 minutes
       ▼
┌─────────────────┐
│ php artisan     │
│ publish:auto    │
└──────┬──────────┘
       │
       │ Query database
       ▼
┌─────────────────┐
│  Find messages  │
│  WHERE:         │
│  - status =     │
│    'approved'   │
│  - auto_publish │
│    = true       │
└──────┬──────────┘
       │
       │ Messages found?
       ▼
┌─────────────────┐
│ Loop through    │
│ each message    │
│ (max 10)        │
└──────┬──────────┘
       │
       │ For each message
       ▼
┌─────────────────┐
│FacebookService  │
│ publishMessage()│
└──────┬──────────┘
       │
       │ Same flow as manual
       ▼
   [Facebook API]
       │
       │ Update status
       ▼
┌─────────────────┐
│  Message:       │
│  status =       │
│  'published'    │
│  published_at = │
│  now()          │
└─────────────────┘
```

## 🎯 User Journey Flow

### Journey 1: First Time Setup

```
User
 │
 ├─► Run setup.bat
 │   └─► Install dependencies
 │   └─► Create .env
 │   └─► Generate app key
 │
 ├─► Edit .env
 │   └─► Add Telegram token
 │   └─► Add Facebook token
 │
 ├─► Run migrations
 │   └─► Create tables
 │   └─► Seed settings
 │
 ├─► Start server
 │   └─► php -S localhost:8000 -t public
 │
 └─► Visit dashboard
     └─► Ready to use! ✅
```

### Journey 2: Daily Workflow

```
User
 │
 ├─► Open Dashboard
 │   └─► View stats
 │   └─► See pending messages
 │
 ├─► Click "Sync Telegram"
 │   └─► Fetch latest messages
 │
 ├─► Go to Messages page
 │   └─► Filter by status: pending
 │   └─► Review messages
 │
 ├─► Select messages
 │   └─► Click "Approve Selected"
 │   └─► Or approve individually
 │
 ├─► Go to Publish Queue
 │   └─► See approved messages
 │   └─► Click "Publish All"
 │   └─► Or publish individually
 │
 ├─► Go to Analytics
 │   └─► View charts
 │   └─► Check success rate
 │   └─► Review logs
 │
 └─► Posts appear on Facebook! ✅
```

### Journey 3: Enable Auto-Publish

```
User
 │
 ├─► Go to Settings
 │   └─► Enable "Auto-Publish"
 │   └─► Set interval (30 min)
 │   └─► Save settings
 │
 ├─► Go to Messages
 │   └─► For each message:
 │       └─► Approve
 │       └─► Toggle "Auto-Publish" ON
 │
 ├─► Start scheduler
 │   └─► php artisan schedule:work
 │
 └─► Sit back and relax! 🎉
     └─► Messages publish automatically
```

## 🗂️ Database Relationships

```
┌────────────────────────┐
│   telegram_messages    │
├────────────────────────┤
│ id (PK)                │
│ telegram_message_id    │
│ channel_id             │
│ content                │
│ media_type             │
│ media_files (JSON)     │
│ status                 │◄───┐
│ auto_publish           │    │
│ facebook_post_id       │    │
└────────┬───────────────┘    │
         │                     │
         │ has many            │
         │                     │
         ▼                     │
┌────────────────────────┐    │
│    publish_logs        │    │
├────────────────────────┤    │
│ id (PK)                │    │ belongs to
│ telegram_message_id(FK)├────┘
│ facebook_post_id       │
│ status                 │
│ error_message          │
│ response_data (JSON)   │
│ attempted_at           │
└────────────────────────┘

┌────────────────────────┐
│      settings          │
├────────────────────────┤
│ id (PK)                │
│ key                    │
│ value                  │
│ type                   │
│ description            │
└────────────────────────┘
(Independent table)
```

## 🔐 Security Flow

```
Request
   │
   ├─► CSRF Token Validation
   │   └─► Blade @csrf
   │   └─► Laravel middleware
   │
   ├─► Input Validation
   │   └─► Form Request validation
   │   └─► Controller validation
   │
   ├─► SQL Injection Prevention
   │   └─► Eloquent ORM
   │   └─► Query Builder
   │
   ├─► XSS Prevention
   │   └─► Blade {{ }} auto-escapes
   │   └─► htmlspecialchars()
   │
   └─► API Token Security
       └─► Stored in .env
       └─► Never exposed in UI
       └─► Masked in settings
```

## ⚡ Performance Optimization

```
┌─────────────────────┐
│   Performance       │
│   Strategies        │
└──────┬──────────────┘
       │
       ├─► Database Indexing
       │   ├─► telegram_message_id (unique)
       │   ├─► status (index)
       │   └─► telegram_date (index)
       │
       ├─► Query Optimization
       │   ├─► Lazy loading relationships
       │   ├─► Pagination (20 per page)
       │   └─► Selective column fetching
       │
       ├─► Caching
       │   ├─► Config cache
       │   ├─► Route cache
       │   └─► View cache
       │
       └─► Batch Processing
           ├─► Bulk approve/reject
           ├─► Bulk publish
           └─► Max 10 auto-publish per run
```

## 📊 Analytics Data Flow

```
┌─────────────────┐
│  Raw Data       │
│  (Messages,     │
│   PublishLogs)  │
└────────┬────────┘
         │
         │ Aggregation queries
         ▼
┌─────────────────────┐
│ DashboardController │
│  calculateStats()   │
└────────┬────────────┘
         │
         ├─► Total counts
         ├─► Status breakdown
         ├─► Success rate %
         ├─► Hourly distribution
         └─► Last 7 days data
         │
         ▼
┌─────────────────┐
│  View with      │
│  $stats array   │
└────────┬────────┘
         │
         │ JSON encode
         ▼
┌─────────────────┐
│   Chart.js      │
│   Renders       │
│   - Line chart  │
│   - Pie chart   │
│   - Bar chart   │
└─────────────────┘
```

## 🎨 UI Component Hierarchy

```
┌──────────────────────────────────┐
│      layouts/app.blade.php       │
│  ┌────────────────────────────┐  │
│  │  Sidebar Navigation        │  │
│  │  - Dashboard               │  │
│  │  - Messages                │  │
│  │  - Publish Queue           │  │
│  │  - Analytics               │  │
│  │  - Settings                │  │
│  └────────────────────────────┘  │
│  ┌────────────────────────────┐  │
│  │  Header Bar                │  │
│  │  - Page title              │  │
│  │  - Sync button             │  │
│  └────────────────────────────┘  │
│  ┌────────────────────────────┐  │
│  │  Alert Messages            │  │
│  │  - Success alerts          │  │
│  │  - Error alerts            │  │
│  └────────────────────────────┘  │
│  ┌────────────────────────────┐  │
│  │  Main Content              │  │
│  │  @yield('content')         │  │
│  │  ┌──────────────────────┐  │  │
│  │  │  Page-specific view  │  │  │
│  │  │  (dashboard, etc)    │  │  │
│  │  └──────────────────────┘  │  │
│  └────────────────────────────┘  │
│  ┌────────────────────────────┐  │
│  │  JavaScript (@stack)       │  │
│  │  - Chart.js scripts        │  │
│  │  - Interactive features    │  │
│  └────────────────────────────┘  │
└──────────────────────────────────┘
```

---

These diagrams illustrate how all components work together
to create a seamless Telegram-to-Facebook publishing system!
