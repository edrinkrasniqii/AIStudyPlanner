@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-gray-900 dark:text-white text-center">🛠 Admin Dashboard</h1>

        <div class="space-y-6">
            <!-- Manage Users -->
            <a href="{{ route('admin.users') }}" class="block p-6 rounded-lg bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 shadow">
                <h2 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">👥 Manage Users</h2>
                <p class="text-gray-600 dark:text-gray-300">View, edit, or delete users.</p>
            </a>

            <!-- Manage Groups -->
            <a href="{{ route('admin.groups') }}" class="block p-6 rounded-lg bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 shadow">
                <h2 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">🧑‍🤝‍🧑 Manage Groups</h2>
                <p class="text-gray-600 dark:text-gray-300">View and manage study groups.</p>
            </a>

            <!-- Admin Logs -->
            <a href="{{ route('admin.logs') }}" class="block p-6 rounded-lg bg-gray-200 dark:bg-gray-800 hover:bg-gray-300 dark:hover:bg-gray-700 shadow">
                <h2 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">📜 Admin Logs</h2>
                <p class="text-gray-600 dark:text-gray-300">View actions taken by admins.</p>
            </a>
        </div>
    </div>
</div>
@endsection
