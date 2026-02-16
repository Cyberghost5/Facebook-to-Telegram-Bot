# Laravel Log Viewer Script
# Quick commands to view and analyze logs

Write-Host "🔍 Laravel Log Viewer" -ForegroundColor Cyan
Write-Host "=====================" -ForegroundColor Cyan
Write-Host ""

$logFile = "storage/logs/laravel.log"

if (-not (Test-Path $logFile)) {
    Write-Host "❌ Log file not found: $logFile" -ForegroundColor Red
    exit 1
}

function Show-Menu {
    Write-Host ""
    Write-Host "Select an option:" -ForegroundColor Yellow
    Write-Host "  1. View last 50 lines (live tail)" -ForegroundColor White
    Write-Host "  2. View today's logs" -ForegroundColor White
    Write-Host "  3. View errors only" -ForegroundColor White
    Write-Host "  4. View sync operations" -ForegroundColor White
    Write-Host "  5. View publish operations" -ForegroundColor White
    Write-Host "  6. View user actions" -ForegroundColor White
    Write-Host "  7. View console commands" -ForegroundColor White
    Write-Host "  8. Search by message ID" -ForegroundColor White
    Write-Host "  9. Today's statistics" -ForegroundColor White
    Write-Host " 10. Clear log file" -ForegroundColor White
    Write-Host "  0. Exit" -ForegroundColor White
    Write-Host ""
}

function Show-LiveTail {
    Write-Host "📡 Live log monitoring (Ctrl+C to stop)..." -ForegroundColor Green
    Get-Content $logFile -Wait -Tail 50
}

function Show-TodayLogs {
    $today = Get-Date -Format "yyyy-MM-dd"
    Write-Host "📅 Logs for $today" -ForegroundColor Green
    Select-String -Path $logFile -Pattern $today | Select-Object -Last 100 | ForEach-Object { $_.Line }
}

function Show-Errors {
    Write-Host "❌ Error logs" -ForegroundColor Red
    Select-String -Path $logFile -Pattern "ERROR" | Select-Object -Last 50 | ForEach-Object { $_.Line }
}

function Show-SyncOps {
    Write-Host "🔄 Sync operations" -ForegroundColor Blue
    Select-String -Path $logFile -Pattern "Telegram Sync|Fetching Telegram" | Select-Object -Last 50 | ForEach-Object { $_.Line }
}

function Show-PublishOps {
    Write-Host "📤 Publish operations" -ForegroundColor Blue
    Select-String -Path $logFile -Pattern "Publishing to Facebook|Facebook Publish" | Select-Object -Last 50 | ForEach-Object { $_.Line }
}

function Show-UserActions {
    Write-Host "👤 User actions" -ForegroundColor Blue
    Select-String -Path $logFile -Pattern "User Initiated|Message Approved|Message Rejected|Message Deleted" | Select-Object -Last 50 | ForEach-Object { $_.Line }
}

function Show-ConsoleCommands {
    Write-Host "⚙️ Console commands" -ForegroundColor Blue
    Select-String -Path $logFile -Pattern "Console:" | Select-Object -Last 50 | ForEach-Object { $_.Line }
}

function Search-MessageId {
    $msgId = Read-Host "Enter message ID to search"
    Write-Host "🔎 Searching for message ID: $msgId" -ForegroundColor Blue
    Select-String -Path $logFile -Pattern "message_id.*$msgId" | ForEach-Object { $_.Line }
}

function Show-Stats {
    $today = Get-Date -Format "yyyy-MM-dd"
    $todayLogs = Select-String -Path $logFile -Pattern $today
    
    $syncs = ($todayLogs | Select-String "Telegram Sync Completed").Count
    $publishes = ($todayLogs | Select-String "Facebook Publish Successful").Count
    $errors = ($todayLogs | Select-String "ERROR").Count
    $approvals = ($todayLogs | Select-String "Message Approved").Count
    $rejections = ($todayLogs | Select-String "Message Rejected").Count
    
    Write-Host ""
    Write-Host "📊 Today's Statistics ($today)" -ForegroundColor Cyan
    Write-Host "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" -ForegroundColor Cyan
    Write-Host "  Syncs completed:    $syncs" -ForegroundColor White
    Write-Host "  Messages published: $publishes" -ForegroundColor Green
    Write-Host "  Messages approved:  $approvals" -ForegroundColor Blue
    Write-Host "  Messages rejected:  $rejections" -ForegroundColor Yellow
    Write-Host "  Errors:             $errors" -ForegroundColor Red
    Write-Host ""
    
    # File size
    $size = (Get-Item $logFile).Length / 1KB
    Write-Host "  Log file size:      $([math]::Round($size, 2)) KB" -ForegroundColor Gray
}

function Clear-LogFile {
    $confirm = Read-Host "⚠️  Are you sure you want to clear the log file? (yes/no)"
    if ($confirm -eq "yes") {
        Clear-Content $logFile
        Write-Host "✅ Log file cleared" -ForegroundColor Green
    } else {
        Write-Host "❌ Cancelled" -ForegroundColor Yellow
    }
}

# Main loop
while ($true) {
    Show-Menu
    $choice = Read-Host "Enter choice"
    
    switch ($choice) {
        "1" { Show-LiveTail }
        "2" { Show-TodayLogs }
        "3" { Show-Errors }
        "4" { Show-SyncOps }
        "5" { Show-PublishOps }
        "6" { Show-UserActions }
        "7" { Show-ConsoleCommands }
        "8" { Search-MessageId }
        "9" { Show-Stats }
        "10" { Clear-LogFile }
        "0" { 
            Write-Host "👋 Goodbye!" -ForegroundColor Cyan
            exit 0 
        }
        default { 
            Write-Host "❌ Invalid choice" -ForegroundColor Red 
        }
    }
    
    Write-Host ""
    Read-Host "Press Enter to continue"
    Clear-Host
}
