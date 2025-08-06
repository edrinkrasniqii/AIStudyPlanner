@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">📋 My Tasks</h1>

        <!-- Action Buttons -->
        <div class="flex justify-between mb-6">
            <a href="{{ route('ai.generate') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded shadow">
                Generate Study Plan with AI
            </a>
            <a href="{{ route('tasks.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                + New Task
            </a>
        </div>

        <!-- Filter + Search -->
        <form method="GET" action="{{ route('tasks.index') }}" class="mb-6 flex flex-col sm:flex-row gap-4 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tasks..." class="px-4 py-2 rounded border w-full sm:w-auto dark:bg-gray-800 dark:border-gray-600 dark:text-white">

            <select name="status" class="px-4 py-2 rounded border dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                <option value="">All</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Filter
            </button>
        </form>

        <!-- Task List -->
        @forelse ($tasks as $task)
            <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow mb-6">
                <div class="flex justify-between items-center mb-2">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $task->title }}</h2>
                    <span class="text-xs px-2 py-1 rounded-full {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
                <p class="text-gray-700 dark:text-gray-300 mb-1">{{ $task->description }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Due: {{ $task->due_date }}</p>

                @if ($task->group)
    <p class="text-sm text-purple-600 dark:text-purple-400">
        Group: {{ $task->group->name }}
    </p>
@endif


                <!-- Actions -->
                <div class="mt-4 space-x-3">
                @if ($task->status !== 'completed')
    <form action="{{ route('tasks.complete', $task) }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="text-sm text-green-600 hover:underline">
            Mark as Done
        </button>
    </form>
@else
    <span class="text-sm text-green-600">Completed</span>
@endif


                    <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-blue-600 hover:underline">Edit</a>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline delete-task-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="text-sm text-red-600 hover:underline delete-btn">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-600 dark:text-gray-300">No tasks found.</p>
        @endforelse

        <!-- Pagination -->
        <div class="mt-10 mb-16 flex justify-center">
            {{ $tasks->withQueryString()->links() }}
        </div>

        <!-- Footer -->
        <footer class="text-center text-sm text-gray-500 dark:text-gray-400 mb-6">
            Made with 💙 by students | &copy; {{ date('Y') }} AI Study Planner
        </footer>
    </div>
</div>
@endsection

<!-- Delete Modal -->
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
