@extends('layouts.app')
@section('main-content')
    <main class="flex-1 p-10">
        <h1 class="text-4xl font-bold mb-10">Settings</h1>

        <!-- Preferences -->
        <section class="bg-white p-6 rounded-xl shadow border border-gray-300 mb-8">
            <h2 class="text-xl font-semibold mb-4">Preferences</h2>

            <div class="flex items-center justify-between py-3">
                <span>Email Notifications</span>
                <input type="checkbox" class="h-5 w-5">
            </div>

            <div class="flex items-center justify-between py-3">
                <span>Marketing Emails</span>
                <input type="checkbox" class="h-5 w-5">
            </div>

            <div class="flex items-center justify-between py-3">
                <span>Push Notifications</span>
                <input type="checkbox" class="h-5 w-5">
            </div>
        </section>

        <!-- Privacy -->
        <section class="bg-white p-6 border border-gray-300 rounded-xl shadow mb-8">
        <h2 class="text-xl font-semibold mb-4">Privacy</h2>

        <div class="mb-4">
            <label class="block mb-1 text-sm">Profile Visibility</label>
            <select class="w-full border border-gray-400/50 bg-gray-300/40 rounded-lg p-2">
                <option>Public</option>
                <option>Private</option>
            </select>
        </div>

        <div>
            <label class="block mb-1 text-sm">Data Sharing</label>
            <select class="w-full border-gray-400/50 bg-gray-300/40 border rounded-lg p-2">
                <option>Disabled</option>
                <option>Enabled</option>
            </select>
        </div>
        </section>

        <section class="bg-white border border-gray-300 p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-4">Danger Zone</h2>

        <button class="bg-red-600 text-white px-6 py-3 rounded-lg">
            Delete Account
        </button>
        </section>
    </main>
    </div>
@endsection