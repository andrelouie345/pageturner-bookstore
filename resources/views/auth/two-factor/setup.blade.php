@extends('layouts.app')

@section('title', 'Two-Factor Authentication Setup')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Two-Factor Authentication
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Add an extra layer of security to your account
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                    @if ($user->isTwoFactorEnabled())
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded">
                            <p class="text-green-800">
                                ✓ Two-factor authentication is currently <strong>enabled</strong>.
                            </p>
                            <p class="text-sm text-green-600 mt-2">
                                You have {{ $remainingCodes }} backup codes remaining.
                            </p>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-lg font-semibold mb-4">{{ __('Disable Two-Factor Authentication') }}</h3>
                            <p class="text-gray-600 mb-4">
                                Disabling two-factor authentication will remove the extra security from your account.
                            </p>

                            <form method="POST" action="{{ route('two-factor.disable') }}">
                                @csrf
                                @method('DELETE')

                                <div class="mb-4">
                                    <x-input-label for="password" :value="__('Password')" />
                                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <x-danger-button>
                                    {{ __('Disable 2FA') }}
                                </x-danger-button>
                            </form>
                        </div>
                    @else
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold mb-2">{{ __('Enhanced Security') }}</h3>
                            <p class="text-gray-600 mb-4">
                                Two-factor authentication adds an extra layer of security to your account. In addition to your password, you'll need to enter a code sent to your email when logging in.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('two-factor.enable') }}">
                            @csrf
                            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                Enable Two-Factor Authentication
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
