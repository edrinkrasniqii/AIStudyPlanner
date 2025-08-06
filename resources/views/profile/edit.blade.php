@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-2xl mx-auto space-y-12">

        <h1 class="text-3xl font-bold text-center text-gray-900 dark:text-white">
            👤 Profile Settings
        </h1>

        <!-- Update Profile Info -->
        <form method="POST" action="{{ route('profile.update') }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-1 font-medium">Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                       class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div>
                <label class="block text-gray-700 dark:text-gray-200 mb-1 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <div class="text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded shadow">
                    Save Changes
                </button>
            </div>
        </form>

        <!-- Update Password -->
<form method="POST" action="{{ route('password.update') }}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
    @csrf
    @method('PUT')

    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Change Password</h2>

    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-1 font-medium">Current Password</label>
        <input type="password" name="current_password" required
               class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
    </div>

    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-1 font-medium">New Password</label>
        <input type="password" name="password" required
               class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
    </div>

    <div>
        <label class="block text-gray-700 dark:text-gray-200 mb-1 font-medium">Confirm New Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full border border-gray-300 dark:border-gray-700 p-3 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
    </div>

    <div class="text-right">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded shadow">
            Update Password
        </button>
    </div>
</form>


        <!-- Delete Account (Optional) -->
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');"
              class="bg-red-50 dark:bg-red-900 p-6 rounded-lg shadow space-y-4">
            @csrf
            @method('DELETE')

            <p class="text-red-700 dark:text-red-300">
                Deleting your account is permanent and cannot be undone.
            </p>

            <div>
                <label class="block text-red-700 dark:text-red-300 font-medium mb-1">Confirm Password</label>
                <input type="password" name="password" required
                       class="w-full border border-red-300 dark:border-red-600 p-3 rounded bg-white dark:bg-red-950 text-red-900 dark:text-red-200">
            </div>

            <div class="text-right">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded shadow">
                    Delete Account
                </button>
            </div>
        </form>

        <div class="text-center">
            <a href="{{ route('dashboard') }}" class="text-blue-500 hover:underline">← Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
