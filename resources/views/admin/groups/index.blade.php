@extends('layouts.app') <!-- Use your main layout -->

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">👩‍👩‍👧‍👦 All Groups</h1>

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
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">ID</th>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">Group Name</th>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">Members</th>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">Created At</th>
                        <th class="px-4 py-2 border-b text-left text-gray-800 dark:text-white">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $group)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $group->id }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $group->name }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $group->users_count }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">{{ $group->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2 border-b text-gray-900 dark:text-gray-200">
                                <a href="{{ route('admin.group.edit', $group->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.group.delete', $group->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline ml-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 dark:text-gray-400 py-4">No groups found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
