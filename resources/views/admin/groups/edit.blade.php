@extends('layouts.app') <!-- Use your existing layout -->

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">✏️ Edit Group</h1>

        <!-- Back to Groups Button -->
        <div class="mb-4">
            <a href="{{ route('admin.groups') }}" 
               class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow">
                ⬅ Back to Groups
            </a>
        </div>

        <!-- Edit Group Name -->
        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-6 shadow mb-6">
            <form action="{{ route('admin.group.update', $group->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('POST')
                <div>
                    <label for="name" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Group Name:</label>
                    <input type="text" name="name" id="name" value="{{ $group->name }}" 
                           class="w-full px-4 py-2 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    💾 Save Changes
                </button>
            </form>
        </div>

        <!-- Group Members -->
        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-6 shadow mb-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">👥 Group Members</h2>
            <ul>
                @forelse ($group->users as $user)
                    <li class="flex justify-between items-center border-b py-2 dark:border-gray-700">
                        <span class="text-gray-900 dark:text-gray-200">{{ $user->name }} ({{ $user->email }})</span>
                        <form action="{{ route('admin.group.user.remove', [$group->id, $user->id]) }}" 
                              method="POST" onsubmit="return confirm('Remove {{ $user->name }} from this group?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">🗑 Remove</button>
                        </form>
                    </li>
                @empty
                    <li class="text-gray-500 dark:text-gray-400">No members in this group.</li>
                @endforelse
            </ul>
        </div>

        <!-- Group Tasks -->
        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-6 shadow">
            <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">📄 Group Tasks</h2>
            <ul>
                @forelse ($group->tasks as $task)
                    <li class="flex justify-between items-center border-b py-2 dark:border-gray-700">
                        <span class="text-gray-900 dark:text-gray-200">{{ $task->title }}</span>
                        <div class="space-x-2">
                            <a href="{{ route('admin.group.task.comments', [$group->id, $task->id]) }}" 
                               class="text-green-600 hover:underline">💬 View Comments</a>
                            <a href="{{ route('admin.task.edit', $task->id) }}" 
                               class="text-blue-600 hover:underline">✏️ Edit</a>
                            <form action="{{ route('admin.task.delete', $task->id) }}" method="POST" class="inline-block" 
                                  onsubmit="return confirm('Are you sure you want to delete this task?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">🗑 Delete</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="text-gray-500 dark:text-gray-400">No tasks in this group.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
