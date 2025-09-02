@extends('layouts.auth')
@section('page-title', 'SignIn')
@section('title', 'SignIn')

@section('content')

    <form method="POST" action="{{ route('login') }}" class="flex flex-col items-center justify-center gap-4">
        @csrf
        <div>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                class="border border-gray-300 p-2 mb-[10px] w-[270px] rounded">
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <input type="password" name="password" placeholder="Password" required autocomplete="current-password"
                class="border border-gray-300 p-2 w-[270px] rounded">
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="flex items-center justify-end">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

        </div>
        <button type="submit" class="brown-bg text-white p-2 rounded w-[100px] cursor-pointer">Sign In</button>
        
        
        <!-- Remember Me -->
        <div class="block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>
        <div class="flex items-center justify-end">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('register') }}">
                {{ __("don't have an account?") }}
            </a>
        </div>


    </form>
@endsection
