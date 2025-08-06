@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white min-h-screen py-12 px-6">
    
    <div class="max-w-6xl mx-auto text-center">
        
        <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
            Welcome, {{ Auth::user()->name }} 👋
        </h1>
        <p class="text-lg text-gray-500 dark:text-gray-300 mb-10">
            What would you like to work on today?
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 text-left">
            <!-- My Tasks -->
            <a href="{{ route('tasks.index') }}" class="bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">📝 My Tasks</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">View and manage your tasks.</p>
            </a>

            <!-- AI Study Plan -->
            <a href="{{ route('ai.generate') }}" class="bg-white dark:bg-gray-800 hover:bg-purple-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">🤖 AI Study Plan</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Generate a study plan with AI.</p>
            </a>

            <!-- My Groups -->
            <a href="{{ route('groups.index') }}" class="bg-white dark:bg-gray-800 hover:bg-green-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">👥 My Groups</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">See and manage your study groups.</p>
            </a>

            <!-- Create Group -->
            <a href="{{ route('groups.create') }}" class="bg-white dark:bg-gray-800 hover:bg-green-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">➕ Create Group</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Start a new group and invite others.</p>
            </a>

            <!-- Join Group -->
            <a href="{{ route('groups.join.form') }}" class="bg-white dark:bg-gray-800 hover:bg-yellow-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">🔑 Join Group</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Use a code to join a group.</p>
            </a>

            <!-- Profile -->
            <a href="{{ route('profile.edit') }}" class="bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">⚙️ Profile</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Manage your profile and account.</p>
            </a>

            <!-- View Progress -->
            <a href="{{ route('tasks.progress') }}" class="bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">📊 View Progress</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Visual overview of completed tasks.</p>
            </a>
            
            <!-- AI Insights -->
            <a href="{{ route('insights.index') }}" class="bg-white dark:bg-gray-800 hover:bg-blue-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">📈 AI Insights</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Analyze your study patterns and performance.</p>
            </a>

            <!-- Admin Dashboard (only visible to admins) -->
            @if(auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}" class="bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-gray-700 p-6 rounded-lg shadow transition">
                <h2 class="text-xl font-semibold">🛠️ Admin Dashboard</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Access admin tools and user management.</p>
            </a>
            @endif

        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-16 text-center text-sm text-gray-500 dark:text-gray-400">
        Made with 💙 for students | &copy; {{ date('Y') }} AI Study Planner
        <a href="{{ route('about') }}" class="text-blue-400 hover:underline">About</a>
    </footer>
</div>
@endsection
