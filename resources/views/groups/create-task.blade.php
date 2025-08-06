@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">
            ➕ New Task for "{{ $group->name }}"
        </h1>

        <form action="{{ route('groups.tasks.store', $group) }}" method="POST" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg space-y-6">
            @csrf

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Title</label>
                <input type="text" name="title" required class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Description</label>
                <textarea name="description" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white"></textarea>
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Due Date</label>
                <input type="datetime-local" name="due_date" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('groups.tasks', $group) }}" class="text-blue-500 hover:underline">← Back to Group</a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow">
                    Save Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
