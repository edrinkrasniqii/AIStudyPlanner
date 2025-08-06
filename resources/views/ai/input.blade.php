@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">
            🧠 Generate a Study Plan
        </h1>

        <form action="{{ route('ai.generate') }}" method="GET" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg space-y-6">
            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Subject</label>
                <input type="text" name="subject" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white" placeholder="e.g. History, Biology" required>
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Duration (Days)</label>
                <input type="number" name="days" value="7" min="1" max="30" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div>
                <label class="block font-medium text-gray-800 dark:text-gray-200 mb-1">Focus (Optional)</label>
                <input type="text" name="focus" class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white" placeholder="e.g. Theory-heavy, Practical exercises">
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ url('/dashboard') }}" class="text-blue-500 hover:underline">← Back to Dashboard</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold shadow">
                    Generate Plan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
