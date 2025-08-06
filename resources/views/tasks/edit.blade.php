@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">
            ✏️ Edit Task
        </h1>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Title</label>
                <input type="text" name="title" value="{{ $task->title }}" required class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Description</label>
                <textarea name="description" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">{{ $task->description }}</textarea>
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Due Date</label>
                <input type="datetime-local" name="due_date" value="{{ \Carbon\Carbon::parse($task->due_date)->format('Y-m-d\TH:i') }}" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div>
    <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Assign to Group</label>
    <select name="group_id" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
        <option value="">None</option>
        @foreach ($groups as $group)
        <option value="{{ $group->id }}" {{ (old('group_id') ?? $task->group_id) == $group->id ? 'selected' : '' }}>
                {{ $group->name }}
            </option>
        @endforeach
    </select>
</div>

            <div class="flex justify-between items-center">
                <a href="{{ route('tasks.index') }}" class="text-blue-500 hover:underline">← Back to Tasks</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded shadow">
                    Update Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
