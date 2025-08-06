@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">
            💬 Comments for Task: {{ $task->title }}
        </h1>

        <div class="space-y-4">
            @forelse($comments as $comment)
                <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-4 shadow text-gray-900 dark:text-gray-200">
                    <p class="mb-2">{{ $comment->body }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        By {{ $comment->user->name }} on {{ $comment->created_at->format('Y-m-d H:i') }}
                    </p>
                    <form action="{{ route('admin.comment.delete', $comment->id) }}" method="POST" onsubmit="return confirm('Delete this comment?');" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">🗑 Delete</button>
                    </form>
                </div>
            @empty
                <p class="text-center text-gray-500 dark:text-gray-400">No comments found for this task.</p>
            @endforelse
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.group.tasks', $group->id) }}"
               class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                ⬅ Back to Tasks
            </a>
        </div>
    </div>
</div>
@endsection
