@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <h1 class="text-3xl font-bold mb-6">🧠 AI-Generated Study Plan</h1>

    <form action="{{ route('ai.import') }}" method="POST" class="space-y-4 bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf

        @foreach ($lines as $index => $line)
            <div class="flex items-start gap-3 border border-gray-200 dark:border-gray-700 p-3 rounded bg-gray-50 dark:bg-gray-900">
                <input type="checkbox" name="tasks[]" value="{{ $line }}" class="mt-1">
                <label class="text-gray-800 dark:text-gray-200">{{ $line }}</label>
            </div>
        @endforeach

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('ai.generate') }}" class="text-blue-600 hover:underline">← Regenerate Plan</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
                Import Selected Tasks
            </button>
        </div>
    </form>
</div>
@endsection

