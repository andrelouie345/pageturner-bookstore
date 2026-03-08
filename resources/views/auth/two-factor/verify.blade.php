@extends('layouts.app')

@section('title', 'Two-Factor Verification')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Two-Factor Verification
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Enter the code sent to your email
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <div class="mb-4 text-sm text-gray-600">
                You have two-factor authentication enabled. Please enter the verification code sent to your email.
            </div>

            <form method="POST" action="{{ route('two-factor.verify.post') }}">
                @csrf

                <div class="mt-4">
                    <label for="code" class="block text-sm font-medium text-gray-700">Verification Code</label>
                    <input id="code" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" type="text" name="code" placeholder="000000" maxlength="6" required autofocus>
                    @error('code')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mt-4">
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Verify
                    </button>
                </div>

                <div class="mt-4 text-center">
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">
                            Cancel and logout
                        </button>
                    </form>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-4 text-center">
                    <form method="POST" action="{{ route('two-factor.resend') }}">
                        @csrf
                        <button type="submit" class="text-sm text-blue-600 hover:text-blue-900">
                            Did not receive the code? Resend
                        </button>
                    </form>
                </div>
            </form>
        </div>
    </div>
@endsection
