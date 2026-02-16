<?php

namespace App\Http\Controllers;

use App\Models\TelegramMessage;
use App\Models\PublishLog;
use App\Models\Setting;
use App\Services\TelegramService;
use App\Services\FacebookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Display the main dashboard
     */
    public function index()
    {
        try {
            $stats = [
                'total_messages' => TelegramMessage::count(),
                'pending_messages' => TelegramMessage::where('status', 'pending')->count(),
                'approved_messages' => TelegramMessage::where('status', 'approved')->count(),
                'published_messages' => TelegramMessage::where('status', 'published')->count(),
                'rejected_messages' => TelegramMessage::where('status', 'rejected')->count(),
                'success_rate' => $this->calculateSuccessRate(),
                'today_published' => TelegramMessage::where('status', 'published')
                    ->whereDate('published_at', today())
                    ->count(),
                'auto_publish_enabled' => Setting::get('auto_publish_enabled', false),
            ];

            $recentMessages = TelegramMessage::with('publishLogs')
                ->orderBy('telegram_date', 'desc')
                ->take(10)
                ->get();

            $chartData = $this->getChartData();

            return view('dashboard.index', compact('stats', 'recentMessages', 'chartData'));
        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());
            return view('dashboard.index', [
                'stats' => [
                    'total_messages' => 0,
                    'pending_messages' => 0,
                    'approved_messages' => 0,
                    'published_messages' => 0,
                    'rejected_messages' => 0,
                    'success_rate' => 0,
                    'today_published' => 0,
                    'auto_publish_enabled' => false,
                ],
                'recentMessages' => collect([]),
                'chartData' => [
                    'labels' => [],
                    'published' => [],
                    'pending' => [],
                ],
            ]);
        }
    }

    /**
     * Calculate publish success rate
     */
    private function calculateSuccessRate(): float
    {
        $total = PublishLog::count();
        
        if ($total === 0) {
            return 0;
        }

        $successful = PublishLog::where('status', 'success')->count();
        
        return round(($successful / $total) * 100, 2);
    }

    /**
     * Get data for charts
     */
    private function getChartData(): array
    {
        $last7Days = [];
        $publishedData = [];
        $pendingData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $last7Days[] = now()->subDays($i)->format('M d');
            
            $publishedData[] = TelegramMessage::whereDate('published_at', $date)->count();
            $pendingData[] = TelegramMessage::where('status', 'pending')
                ->whereDate('telegram_date', $date)
                ->count();
        }

        return [
            'labels' => $last7Days,
            'published' => $publishedData,
            'pending' => $pendingData,
        ];
    }

    /**
     * Show analytics page
     */
    public function analytics()
    {
        $stats = [
            'total_by_status' => TelegramMessage::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'total_by_media_type' => TelegramMessage::select('media_type', DB::raw('count(*) as count'))
                ->whereNotNull('media_type')
                ->groupBy('media_type')
                ->pluck('count', 'media_type')
                ->toArray(),
            'publish_logs_by_status' => PublishLog::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'hourly_distribution' => TelegramMessage::select(
                DB::raw('HOUR(telegram_date) as hour'),
                DB::raw('count(*) as count')
            )
                ->groupBy('hour')
                ->pluck('count', 'hour')
                ->toArray(),
        ];

        $recentLogs = PublishLog::with('telegramMessage')
            ->orderBy('attempted_at', 'desc')
            ->take(20)
            ->get();

        return view('dashboard.analytics', compact('stats', 'recentLogs'));
    }
}
