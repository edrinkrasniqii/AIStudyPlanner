@extends('layouts.app') <!-- Reuse your main layout -->

@section('content')
<div class="bg-white dark:bg-gray-900 min-h-screen py-12 px-4">
    <div class="max-w-xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white text-center">✏️ Edit User</h1>

        <form action="{{ route('admin.user.update', $user->id) }}" method="POST" class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            @csrf
            @method('POST')

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.users') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    🔙 Back
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    ✅ Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
