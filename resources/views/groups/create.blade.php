@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-900 dark:text-white">
            👥 Create a New Group
        </h1>

        <form method="POST" action="{{ route('groups.store') }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg space-y-6">
            @csrf

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Group Name</label>
                <input type="text" name="name" required class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Description (Optional)</label>
                <textarea name="description" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"></textarea>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('dashboard') }}" class="text-blue-500 hover:underline">← Back to Dashboard</a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow">
                    Create Group
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
