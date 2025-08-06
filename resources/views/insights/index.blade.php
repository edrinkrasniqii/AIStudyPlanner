@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-10">📊 Study Insights</h1>
       <!-- Task Pacing Style Card -->
<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">📊 Task Pacing Style</h2>

    <p class="text-gray-700 dark:text-gray-300 text-sm">
        Based on your task completion behavior, your pacing style is: 
        <strong class="text-blue-600 dark:text-blue-400">{{ $pacingStyle }}</strong>
    </p>
</div>


@if (!empty($recommendation))
    <div class="bg-indigo-800 text-white rounded-md px-4 py-3 mb-4 shadow">
        🕒 <strong>Recommended Study Time:</strong> {{ $recommendation }}
    </div>
@endif


        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">📅 Tasks Completed Per Day</h2>
            <canvas id="dailyChart" height="100"></canvas>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">⏰ Productivity by Hour</h2>
            <canvas id="hourlyChart" height="100"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dailyData = @json($dailyStats);
    const hourlyData = @json($hourlyStats);

    const dailyLabels = dailyData.map(item => item.date);
    const dailyCounts = dailyData.map(item => item.count);

    const hourlyLabels = hourlyData.map(item => item.hour);
    const hourlyCounts = hourlyData.map(item => item.count);

    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'Tasks Completed',
                data: dailyCounts,
                fill: true,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3,
            }]
        },
    });

    
    

    new Chart(document.getElementById('hourlyChart'), {
        type: 'bar',
        data: {
            labels: hourlyLabels,
            datasets: [{
                label: 'Tasks Completed',
                data: hourlyCounts,
                backgroundColor: '#10b981'
            }]
        },
    });
</script>

@endpush

