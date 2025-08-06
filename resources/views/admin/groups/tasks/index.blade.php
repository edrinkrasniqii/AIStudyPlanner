@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">
            📝 Tasks for Group: {{ $group->name }}
        </h1>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white dark:bg-gray-800 rounded-lg shadow">
                <thead>
                    <tr>
                        <th class="px-4 py-2 border-b text-left text-gray-900 dark:text-white">ID</th>
                        <th class="px-4 py-2 border-b text-left text-gray-900 dark:text-white">Title</th>
                        <th class="px-4 py-2 border-b text-left text-gray-900 dark:text-white">Status</th>
                        <th class="px-4 py-2 border-b text-left text-gray-900 dark:text-white">Due Date</th>
                        <th class="px-4 py-2 border-b text-left text-gray-900 dark:text-white">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($group->tasks as $task)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $task->id }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $task->title }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $task->status }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $task->due_date }}</td>
                            <td class="px-4 py-2 border-b">
                                <a href="{{ route('admin.task.edit', $task->id) }}" 
                                   class="text-blue-600 hover:underline">Edit</a>
                                <a href="{{ route('admin.group.task.comments', [$group->id, $task->id]) }}" 
                                   class="text-green-600 hover:underline ml-2">Comments</a>
                                <form action="{{ route('admin.task.delete', $task->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 dark:text-gray-400 py-4">No tasks found for this group.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Back to Groups Button -->
        <div class="mt-4">
            <a href="{{ route('admin.groups') }}" 
               class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                ⬅ Back to Groups
            </a>
        </div>
    </div>
</div>
@endsection
