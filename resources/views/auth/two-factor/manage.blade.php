@extends('layouts.app')

@section('title', 'Manage Two-Factor Authentication')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Two-Factor Authentication
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Manage your 2FA settings
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded">
                <p class="text-green-800 font-medium">2FA is currently enabled.</p>
                <p class="text-sm text-green-700 mt-1">Backup codes remaining: <strong>{{ $remainingCodes }}</strong></p>
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('info'))
                <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded text-blue-800 text-sm">
                    {{ session('info') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('two-factor.disable') }}" onsubmit="return confirm('Disable two-factor authentication?');">
                @csrf
                @method('DELETE')

                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600">
                    Disable Two-Factor Authentication
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('dashboard.settings') }}" class="text-sm text-gray-600 hover:text-gray-900">Back to Settings</a>
            </div>
        </div>
    </div>
</div>
@endsection
