@extends('layouts.app') <!-- Use your existing layout -->

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">📜 Admin Logs</h1>

        <!-- Back to Dashboard Button -->
        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow">
                ⬅ Back to Admin Dashboard
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white dark:bg-gray-800 rounded-lg shadow">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">#</th>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">Action</th>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $log->key }} - {{ $log->value }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-gray-500 dark:text-gray-400 py-4">No logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
