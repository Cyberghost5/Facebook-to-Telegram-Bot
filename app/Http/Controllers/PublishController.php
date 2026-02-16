<?php

namespace App\Http\Controllers;

use App\Models\TelegramMessage;
use App\Services\FacebookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PublishController extends Controller
{
    private FacebookService $facebookService;

    public function __construct(FacebookService $facebookService)
    {
        $this->facebookService = $facebookService;
    }

    /**
     * Publish a single message to Facebook
     */
    public function publish(TelegramMessage $message)
    {
        Log::info('👤 User Initiated Publish', [
            'message_id' => $message->id,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        if ($message->status === 'published') {
            return redirect()->back()->with('error', 'Message already published');
        }

        $pageAccessToken = config('services.facebook.page_access_token');
        if (empty($pageAccessToken) || $pageAccessToken === 'your_page_access_token') {
            return redirect()->back()->with('error', 'Facebook not configured. Please update your .env file with valid credentials.');
        }

        try {
            $result = $this->facebookService->publishMessage($message);

            if ($result['success']) {
                return redirect()->back()->with('success', 'Message published to Facebook successfully');
            }

            return redirect()->back()->with('error', 'Failed to publish: ' . ($result['error'] ?? 'Unknown error'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Publish failed: ' . $e->getMessage());
        }
    }

    /**
     * Bulk publish approved messages
     */
    public function bulkPublish(Request $request)
    {
        Log::info('👤 User Initiated Bulk Publish', [
            'count' => count($request->message_ids ?? []),
            'ip' => request()->ip()
        ]);
        
        $request->validate([
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:telegram_messages,id',
        ]);

        $messages = TelegramMessage::whereIn('id', $request->message_ids)
            ->where('status', '!=', 'published')
            ->get();

        $successCount = 0;
        $failCount = 0;

        foreach ($messages as $message) {
            $result = $this->facebookService->publishMessage($message);
            
            if ($result['success']) {
                $successCount++;
            } else {
                $failCount++;
            }
        }

        Log::info('📊 Bulk Publish Completed', [
            'success' => $successCount,
            'failed' => $failCount,
            'total' => count($messages)
        ]);

        return redirect()->back()->with('success', 
            "Published {$successCount} messages. {$failCount} failed."
        );
    }

    /**
     * Show publish queue
     */
    public function queue()
    {
        $approvedMessages = TelegramMessage::where('status', 'approved')
            ->orderBy('telegram_date', 'desc')
            ->paginate(20);

        return view('publish.queue', compact('approvedMessages'));
    }
}
