@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">✏️ Edit Task</h1>

        <form action="{{ route('admin.task.update', $task->id) }}" method="POST" class="bg-gray-100 dark:bg-gray-800 rounded-lg p-6 shadow space-y-4">
            @csrf
            @method('POST')

            <div>
                <label for="title" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Title</label>
                <input type="text" name="title" id="title" value="{{ $task->title }}" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div>
                <label for="description" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Description</label>
                <textarea name="description" id="description" rows="3" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ $task->description }}</textarea>
            </div>

            <div>
                <label for="due_date" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Due Date</label>
                <input type="date" name="due_date" id="due_date" value="{{ $task->due_date }}" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div>
                <label for="status" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Status</label>
                <select name="status" id="status" class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">💾 Save Changes</button>
        </form>

        <a href="{{ route('admin.group.tasks', $task->group_id) }}" class="inline-block mt-4 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">⬅ Back to Tasks</a>
    </div>
</div>
@endsection
