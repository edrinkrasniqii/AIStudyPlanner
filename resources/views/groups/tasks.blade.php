@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-900 dark:text-white">
            📚 {{ $group->name }} – Group Tasks
        </h1>

        <div class="text-right mb-6">
            <a href="{{ route('groups.tasks.create', $group) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                + New Group Task
            </a>
        </div>

        <!-- Group Member Task Summary -->
<div class="mb-8">
    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">📊 Member Task Summary</h3>
    <ul class="space-y-2">
        @foreach ($group->users as $user)
            @php
                $completedCount = $user->tasks->filter(fn($task) =>
                    $task->pivot && $task->pivot->completed_at
                )->count();

                $pendingCount = $user->tasks->filter(fn($task) =>
                    $task->pivot && is_null($task->pivot->completed_at)
                )->count();
            @endphp
            <li class="text-sm text-gray-800 dark:text-gray-300">
                <strong>{{ $user->name }}</strong>: 
                <span class="text-green-600">{{ $completedCount }} completed</span>, 
                <span class="text-yellow-600">{{ $pendingCount }} pending</span>
            </li>
        @endforeach
    </ul>
</div>


        @if ($tasks->count())
            @foreach ($tasks as $task)
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $task->title }}</h2>
                    </div>

                    <p class="text-gray-700 dark:text-gray-300 mb-2">{{ $task->description }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Due: {{ $task->due_date }}</p>

                    @php
                        $isAssigned = $task->assigned_user_id === auth()->id();
                        $userCompleted = $task->completers->contains(auth()->id());
                    @endphp

                    @if ($isAssigned && ! $userCompleted)
                        <form action="{{ route('tasks.complete', $task) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded shadow">
                                ✅ Mark as Completed
                            </button>
                        </form>
                    @elseif ($userCompleted)
                        <p class="mt-3 text-green-600 dark:text-green-400 text-sm">You’ve completed this task 🎉</p>
                    @endif

                    @if ($task->completers->count() > 0)
                        <p class="text-sm text-gray-500 dark:text-gray-300 mt-2">
                            Completed by:
                            @foreach ($task->completers as $user)
                                <span class="inline-block bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded text-xs text-gray-800 dark:text-white mr-1">
                                    {{ $user->name }}
                                </span>
                            @endforeach
                        </p>
                    @endif

                    @if ($task->assignee)
                        <p class="text-sm text-purple-600 dark:text-purple-400 mt-2">
                            Claimed by: {{ $task->assignee->name }}
                        </p>
                    @elseif (! $task->assigned_user_id)
                        <form method="POST" action="{{ route('tasks.claim', $task) }}">
                            @csrf
                            <button type="submit" class="mt-3 inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded shadow">
                                Assign to Me
                            </button>
                        </form>
                    @endif

                    @if ($task->user_id === auth()->id())
                        <div class="mt-4 flex space-x-4">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-blue-600 hover:underline">✏️ Edit</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline delete-task-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="text-sm text-red-600 hover:underline delete-btn">🗑️ Delete</button>
                            </form>
                        </div>
                    @endif
                    <!-- Comments Section -->
@if ($task->comments->count())
    <div class="mt-4 border-t border-gray-300 dark:border-gray-600 pt-4">
        <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-2">💬 Comments</h4>
        <ul class="space-y-2 text-sm">
            @foreach ($task->comments->whereNull('parent_id') as $comment)
                <li class="bg-gray-100 dark:bg-gray-700 p-2 rounded">
                    <strong>{{ $comment->user->name }}</strong>: {{ $comment->body }}
                    
                    @if ($comment->replies->count())
                        <ul class="ml-4 mt-2 space-y-1 border-l border-gray-400 pl-2">
                            @foreach ($comment->replies as $reply)
                                <li>
                                    <strong>{{ $reply->user->name }}</strong>: {{ $reply->body }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach

            <!-- Reply Form -->
@if (auth()->check())
    <form action="{{ route('comments.store') }}" method="POST" class="ml-4 mt-2">
        @csrf
        <input type="hidden" name="task_id" value="{{ $task->id }}">
        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
        <textarea name="body" rows="1" required placeholder="Reply..." class="w-full p-2 mt-1 rounded border border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm"></textarea>
        <button type="submit" class="mt-1 px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">Reply</button>
    </form>
@endif

        </ul>
    </div>
@endif

<!-- Add a Comment -->
<div class="mt-4">
    <form action="{{ route('comments.store') }}" method="POST" class="space-y-2">
        @csrf
        <input type="hidden" name="task_id" value="{{ $task->id }}">
        <textarea name="body" rows="2" required class="w-full p-2 rounded border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                  placeholder="Write a comment..."></textarea>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
            Post Comment
        </button>
    </form>
</div>



                    {{-- Activity Log --}}
                    @if ($task->activities->count())
                        <div class="mt-6 text-sm text-gray-500 dark:text-gray-400 border-t pt-4">
                            <strong class="block mb-2 text-gray-700 dark:text-gray-300">📌 Recent Activity:</strong>
                            <ul class="space-y-1">
                                @foreach ($task->activities->sortByDesc('created_at')->take(5) as $activity)
                                    <li>
                                        • <span class="text-blue-600">{{ $activity->user->name }}</span> 
                                        <span class="capitalize">{{ $activity->action }}</span> 
                                        <span class="text-xs text-gray-400">({{ $activity->created_at->diffForHumans() }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <p class="text-center text-gray-600 dark:text-gray-300">No tasks found for this group.</p>
        @endif
    </div>
</div>
@endsection

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-lg max-w-md w-full">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Confirm Deletion</h2>
        <p class="mb-6 text-gray-700 dark:text-gray-300">Are you sure you want to delete this task?</p>
        <div class="flex justify-end gap-4">
            <button id="cancelDelete" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded text-gray-800">Cancel</button>
            <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white hover:bg-red-700 rounded">Delete</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedForm = null;

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            selectedForm = e.target.closest('form');
            document.getElementById('deleteModal').classList.remove('hidden');
        });
    });

    document.getElementById('cancelDelete').addEventListener('click', () => {
        document.getElementById('deleteModal').classList.add('hidden');
        selectedForm = null;
    });

    document.getElementById('confirmDelete').addEventListener('click', () => {
        if (selectedForm) selectedForm.submit();
    });
</script>
@endpush
