@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white min-h-screen py-12 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl font-bold mb-6">📘 About AI Study Planner</h1>

        <p class="text-lg mb-6">
            AI Study Planner is a university project designed to help students manage tasks, track progress, and generate personalized study plans using AI.
        </p>

        <div class="text-left text-base bg-gray-100 dark:bg-gray-800 p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-2">🧰 Built With</h2>
            <ul class="list-disc list-inside">
                <li>Laravel 12 (PHP Framework)</li>
                <li>Laravel Breeze (Auth Scaffolding)</li>
                <li>Tailwind CSS (Styling)</li>
                <li>Chart.js (Progress Chart)</li>
                <li>OpenAI API (AI Study Plans)</li>
                <li>XAMPP (Local Hosting)</li>
            </ul>
        </div>

        <div class="mt-8">
            <h2 class="text-xl font-semibold mb-2">👨‍🎓 Created By</h2>
            <p class="text-lg">Edrin Krasniqi</p>
            
        </div>

        <div class="mt-8">
            <a href="{{ url('/') }}" class="text-blue-500 hover:underline">← Back to Home</a>
        </div>
    </div>
</div>
@endsection
