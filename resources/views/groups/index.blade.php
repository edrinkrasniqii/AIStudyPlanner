@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center text-gray-900 dark:text-white">
            👥 My Study Groups
        </h1>

        @if ($groups->count() > 0)
            <ul class="space-y-6">
                @foreach ($groups as $group)
                    <li>
                        <a href="{{ route('groups.tasks', $group) }}" class="block bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            <h2 class="text-xl font-semibold text-blue-600 dark:text-blue-400">{{ $group->name }}</h2>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                Members:
                                @foreach ($group->users as $member)
                                    <span class="inline-block bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded text-xs text-gray-800 dark:text-white mr-1">
                                        {{ $member->name }}
                                    </span>
                                @endforeach
                            </p>

                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">Join Code: 
                                <span class="inline-block bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white px-2 py-1 rounded text-xs font-mono">
                                    {{ $group->code }}
                                </span>
                            </p>

                            <p class="text-sm text-blue-500 dark:text-blue-300 mt-3 underline">Click to view group tasks →</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-center text-gray-700 dark:text-gray-300">
                <p class="mb-4">You haven't joined any study groups yet.</p>
                <div class="space-x-4">
                    <a href="{{ route('groups.join.form') }}" class="text-blue-500 hover:underline">Join a Group</a>
                    <a href="{{ route('groups.create') }}" class="text-blue-500 hover:underline">Create One</a>
                </div>
            </div>
        @endif

        <div class="text-center mt-10">
            <a href="{{ route('dashboard') }}" class="text-blue-500 hover:underline">← Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
