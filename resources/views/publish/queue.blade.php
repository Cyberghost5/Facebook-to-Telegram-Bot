@extends('layouts.app')

@section('title', 'Publish Queue')
@section('header', 'Publish Queue')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold">Approved Messages Ready to Publish</h3>
                <p class="text-gray-600 text-sm mt-1">{{ $approvedMessages->total() }} messages in queue</p>
            </div>
            <form id="publishAllForm" action="{{ route('publish.bulk') }}" method="POST">
                @csrf
                @foreach($approvedMessages as $message)
                    <input type="hidden" name="message_ids[]" value="{{ $message->id }}">
                @endforeach
                <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700" onclick="return confirm('Publish all {{ $approvedMessages->total() }} messages?')">
                    <i class="fas fa-paper-plane mr-2"></i> Publish All
                </button>
            </form>
        </div>
    </div>

    @if($approvedMessages->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            @foreach($approvedMessages as $message)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    @if($message->media_type && $message->media_files && count($message->media_files) > 0)
                        <div class="h-48 bg-gray-200 overflow-hidden relative">
                            @if($message->media_type === 'photo')
                                @if(count($message->media_files) === 1)
                                    <img src="{{ route('telegram.media', ['fileId' => $message->media_files[0]]) }}" 
                                         alt="Message media" 
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="grid grid-cols-2 gap-1 h-full">
                                        @foreach(array_slice($message->media_files, 0, 4) as $fileId)
                                            <img src="{{ route('telegram.media', ['fileId' => $fileId]) }}" 
                                                 alt="Message media" 
                                                 class="w-full h-full object-cover">
                                        @endforeach
                                    </div>
                                    @if(count($message->media_files) > 4)
                                        <div class="absolute bottom-2 right-2 bg-black bg-opacity-70 text-white px-2 py-1 rounded text-xs">
                                            +{{ count($message->media_files) - 4 }} more
                                        </div>
                                    @endif
                                @endif
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-video text-gray-400 text-4xl"></i>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="p-4">
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">
                                <i class="far fa-calendar-alt"></i> {{ $message->telegram_date->format('M d, Y H:i') }}
                            </p>
                            <p class="text-gray-800">{{ $message->content ? Str::limit($message->content, 150) : '(Media only - no caption)' }}</p>
                        </div>

                        @if($message->media_type)
                            <div class="mb-3">
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                    <i class="fas fa-{{ $message->media_type === 'photo' ? 'image' : 'video' }}"></i>
                                    {{ ucfirst($message->media_type) }}
                                </span>
                            </div>
                        @endif

                        @if($message->auto_publish)
                            <div class="mb-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                    <i class="fas fa-robot"></i> Auto-publish enabled
                                </span>
                            </div>
                        @endif

                        <div class="flex space-x-2">
                            <a href="{{ route('messages.show', $message) }}" class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">
                                <i class="fas fa-eye"></i> View
                            </a>

                            <form action="{{ route('publish.single', $message) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                    <i class="fas fa-paper-plane"></i> Publish
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="bg-white rounded-lg shadow p-4">
            {{ $approvedMessages->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Messages in Queue</h3>
            <p class="text-gray-500">Approve messages to add them to the publish queue</p>
            <a href="{{ route('messages.index') }}" class="inline-block mt-4 px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <i class="fas fa-comments mr-2"></i> Go to Messages
            </a>
        </div>
    @endif
@endsection
