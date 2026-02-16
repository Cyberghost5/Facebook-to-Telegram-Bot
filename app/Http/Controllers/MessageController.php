<?php

namespace App\Http\Controllers;

use App\Models\TelegramMessage;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    private TelegramService $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Display all messages
     */
    public function index(Request $request)
    {
        $query = TelegramMessage::query();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by media type
        if ($request->has('media_type') && $request->media_type !== 'all') {
            $query->where('media_type', $request->media_type);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        $messages = $query->orderBy('telegram_date', 'desc')
            ->paginate(20);

        return view('messages.index', compact('messages'));
    }

    /**
     * Show single message details
     */
    public function show(TelegramMessage $message)
    {
        $message->load('publishLogs');
        
        return view('messages.show', compact('message'));
    }

    /**
     * Sync messages from Telegram
     */
    public function sync()
    {
        Log::info('👤 User Initiated Sync', [
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        $botToken = config('services.telegram.bot_token');
        $channelId = config('services.telegram.channel_id');
        
        // Validate configuration
        if (empty($botToken) || $botToken === 'your_telegram_bot_token_here') {
            return redirect()->back()->with('error', 'Telegram bot token not configured. Please update your .env file and add a valid bot token.');
        }
        
        if (empty($channelId) || $channelId === '@your_channel_username_or_id') {
            return redirect()->back()->with('error', 'Telegram channel ID not configured. Please update your .env file with your channel ID.');
        }
        
        try {
            $synced = $this->telegramService->syncMessages();
            
            if ($synced === 0) {
                return redirect()->back()->with('error', 'No messages found. Make sure your bot is admin in the channel and the channel has messages.');
            }
            
            return redirect()->back()->with('success', "Successfully synced {$synced} messages from Telegram!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Approve a message
     */
    public function approve(TelegramMessage $message)
    {
        $message->update(['status' => 'approved']);
        
        return redirect()->back()->with('success', 'Message approved');
    }

    /**
     * Reject a message
     */
    public function reject(TelegramMessage $message)
    {
        $message->update(['status' => 'rejected']);
        
        return redirect()->back()->with('success', 'Message rejected');
    }

    /**
     * Toggle auto-publish for a message
     */
    public function toggleAutoPublish(TelegramMessage $message)
    {
        $message->update(['auto_publish' => !$message->auto_publish]);
        
        return redirect()->back()->with('success', 'Auto-publish setting updated');
    }

    /**
     * Update message caption
     */
    public function updateCaption(Request $request, TelegramMessage $message)
    {
        $request->validate([
            'content' => 'nullable|string|max:5000',
        ]);

        Log::info('✏️ Caption Updated', [
            'message_id' => $message->id,
            'telegram_msg_id' => $message->telegram_message_id,
            'old_length' => strlen($message->content ?? ''),
            'new_length' => strlen($request->content ?? ''),
            'ip' => request()->ip()
        ]);

        $message->update(['content' => $request->content]);
        
        return redirect()->back()->with('success', 'Caption updated successfully');
    }

    /**
     * Toggle Instagram posting for a message
     */
    public function toggleInstagram(TelegramMessage $message)
    {
        $message->update(['post_to_instagram' => !$message->post_to_instagram]);
        
        $status = $message->post_to_instagram ? 'enabled' : 'disabled';
        
        return redirect()->back()->with('success', "Instagram posting {$status}");
    }

    /**
     * Bulk approve messages
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:telegram_messages,id',
        ]);

        TelegramMessage::whereIn('id', $request->message_ids)
            ->update(['status' => 'approved']);

        return redirect()->back()->with('success', count($request->message_ids) . ' messages approved');
    }

    /**
     * Bulk reject messages
     */
    public function bulkReject(Request $request)
    {
        $request->validate([
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:telegram_messages,id',
        ]);

        TelegramMessage::whereIn('id', $request->message_ids)
            ->update(['status' => 'rejected']);

        return redirect()->back()->with('success', count($request->message_ids) . ' messages rejected');
    }

    /**
     * Delete message
     */
    public function destroy(TelegramMessage $message)
    {
        Log::info('🗑️ Message Deleted', [
            'message_id' => $message->id,
            'telegram_msg_id' => $message->telegram_message_id,
            'ip' => request()->ip()
        ]);
        
        $message->delete();
        
        return redirect()->route('messages.index')->with('success', 'Message deleted successfully');
    }

    /**
     * Get Telegram media file (proxy)
     */
    public function getMedia(string $fileId)
    {
        try {
            $fileUrl = $this->telegramService->getFileUrl($fileId);
            
            if (!$fileUrl) {
                abort(404, 'Media not found');
            }

            // Fetch the file content from Telegram
            $content = file_get_contents($fileUrl);
            
            if ($content === false) {
                abort(404, 'Failed to fetch media');
            }

            // Determine content type from file extension
            $extension = pathinfo(parse_url($fileUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
            $contentType = match(strtolower($extension)) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'mp4' => 'video/mp4',
                'webp' => 'image/webp',
                default => 'application/octet-stream',
            };

            return response($content)
                ->header('Content-Type', $contentType)
                ->header('Cache-Control', 'public, max-age=31536000');
                
        } catch (\Exception $e) {
            Log::error('❌ Failed to fetch Telegram media', [
                'file_id' => $fileId,
                'error' => $e->getMessage()
            ]);
            abort(404, 'Media not found');
        }
    }
}
