@extends('layouts.app')

@section('title', 'Analytics')
@section('header', 'Analytics & Insights')

@section('content')
    <!-- Status Distribution -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Messages by Status</h3>
            <canvas id="statusChart"></canvas>
            <div class="mt-4 space-y-2">
                @foreach($stats['total_by_status'] as $status => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">{{ ucfirst($status) }}</span>
                        <span class="text-sm font-semibold">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Messages by Media Type</h3>
            <canvas id="mediaChart"></canvas>
            <div class="mt-4 space-y-2">
                @foreach($stats['total_by_media_type'] as $type => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">{{ ucfirst($type ?? 'Text only') }}</span>
                        <span class="text-sm font-semibold">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Publish Success Rate -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Publish Success Rate</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($stats['publish_logs_by_status'] as $status => $count)
                @php
                    $colors = [
                        'success' => 'bg-green-100 text-green-800',
                        'failed' => 'bg-red-100 text-red-800',
                        'pending' => 'bg-yellow-100 text-yellow-800',
                    ];
                @endphp
                <div class="p-4 rounded-lg {{ $colors[$status] ?? 'bg-gray-100 text-gray-800' }}">
                    <p class="text-sm font-medium">{{ ucfirst($status) }}</p>
                    <p class="text-3xl font-bold mt-2">{{ $count }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Hourly Distribution -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Message Distribution by Hour</h3>
        <canvas id="hourlyChart" height="80"></canvas>
    </div>

    <!-- Recent Publish Logs -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Recent Publish Activity</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentLogs as $log)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $log->attempted_at->format('M d, H:i') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ Str::limit($log->telegramMessage->content, 50) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'success' => 'bg-green-100 text-green-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded text-xs {{ $statusColors[$log->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($log->error_message)
                                    <span class="text-red-600" title="{{ $log->error_message }}">
                                        <i class="fas fa-exclamation-circle"></i> Error
                                    </span>
                                @elseif($log->facebook_post_id)
                                    <span class="text-green-600">
                                        <i class="fas fa-check-circle"></i> Published
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                No publish activity yet
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($stats['total_by_status'])),
            datasets: [{
                data: @json(array_values($stats['total_by_status'])),
                backgroundColor: [
                    'rgba(234, 179, 8, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Media Type Chart
    const mediaCtx = document.getElementById('mediaChart').getContext('2d');
    new Chart(mediaCtx, {
        type: 'pie',
        data: {
            labels: @json(array_map(fn($k) => ucfirst($k ?? 'Text'), array_keys($stats['total_by_media_type']))),
            datasets: [{
                data: @json(array_values($stats['total_by_media_type'])),
                backgroundColor: [
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(251, 146, 60, 0.8)',
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Hourly Distribution Chart
    const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
    const hours = Array.from({length: 24}, (_, i) => i);
    const hourlyData = hours.map(h => @json($stats['hourly_distribution'])[h] || 0);
    
    new Chart(hourlyCtx, {
        type: 'bar',
        data: {
            labels: hours.map(h => h + ':00'),
            datasets: [{
                label: 'Messages',
                data: hourlyData,
                backgroundColor: 'rgba(99, 102, 241, 0.5)',
                borderColor: 'rgb(99, 102, 241)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endpush
