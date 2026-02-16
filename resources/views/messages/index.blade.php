@extends('layouts.app')

@section('title', 'Messages')
@section('header', 'Telegram Messages')

@section('content')
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('messages.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="all">All</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Media Type</label>
                <select name="media_type" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="all">All</option>
                    <option value="photo" {{ request('media_type') === 'photo' ? 'selected' : '' }}>Photo</option>
                    <option value="video" {{ request('media_type') === 'video' ? 'selected' : '' }}>Video</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search content..." class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    <i class="fas fa-filter mr-2"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form id="bulkForm" method="POST">
            @csrf
            <div class="flex items-center justify-between">
                <div>
                    <input type="checkbox" id="selectAll" class="rounded">
                    <label for="selectAll" class="ml-2 text-sm text-gray-700">Select All</label>
                </div>
                <div class="space-x-2">
                    <button type="button" onclick="submitBulkAction('{{ route('messages.bulk-approve') }}')" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-check mr-2"></i> Approve Selected
                    </button>
                    <button type="button" onclick="submitBulkAction('{{ route('messages.bulk-reject') }}')" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        <i class="fas fa-times mr-2"></i> Reject Selected
                    </button>
                    <button type="button" onclick="submitBulkAction('{{ route('publish.bulk') }}')" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        <i class="fas fa-paper-plane mr-2"></i> Publish Selected
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Messages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @forelse($messages as $message)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($message->media_type && $message->media_files && count($message->media_files) > 0)
                    <div class="h-48 bg-gray-200 overflow-hidden">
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
                    <div class="flex items-start justify-between mb-3">
                        <input type="checkbox" name="message_ids[]" value="{{ $message->id }}" form="bulkForm" class="message-checkbox mt-1 rounded">
                        <div class="flex-1 mx-3">
                            <p class="text-sm text-gray-600 mb-1">
                                <i class="far fa-calendar-alt"></i> {{ $message->telegram_date->format('M d, Y H:i') }}
                            </p>
                            <p class="text-gray-800">{{ $message->content ? Str::limit($message->content, 100) : '(Media only - no caption)' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mb-3">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-blue-100 text-blue-800',
                                'published' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded text-xs {{ $statusColors[$message->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($message->status) }}
                        </span>

                        @if($message->auto_publish)
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                <i class="fas fa-robot"></i> Auto
                            </span>
                        @endif
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('messages.show', $message) }}" class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">
                            <i class="fas fa-eye"></i> View
                        </a>

                        @if($message->status === 'pending')
                            <form action="{{ route('messages.approve', $message) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                        @endif

                        @if($message->status === 'approved')
                            <form action="{{ route('publish.single', $message) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                                    <i class="fas fa-paper-plane"></i> Publish
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-500 text-lg">No messages found</p>
                <p class="text-gray-400 text-sm mt-2">Click "Sync Telegram" to fetch new messages</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="bg-white rounded-lg shadow p-4">
        {{ $messages->links() }}
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.message-checkbox');
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
    });

    function submitBulkAction(action) {
        const form = document.getElementById('bulkForm');
        const checkedBoxes = document.querySelectorAll('.message-checkbox:checked');
        
        if (checkedBoxes.length === 0) {
            alert('Please select at least one message');
            return false;
        }

        if (!confirm(`Are you sure you want to perform this action on ${checkedBoxes.length} message(s)?`)) {
            return false;
        }

        form.action = action;
        form.submit();
    }
</script>
@endpush
