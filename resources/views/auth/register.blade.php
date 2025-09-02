@extends('layouts.auth')
@section('page-title', 'SignIn')
@section('title', 'SignIn')

@section('content')
        <form  method="POST" class="flex flex-col items-center gap-4" action="{{ route('register') }}">
            @csrf

            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}"
                class="border border-gray-300 p-2 mb-[10px] w-[270px] rounded">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                class="border border-gray-300 p-2 mb-[10px] w-[270px] rounded">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
            <input type="password" name="password" placeholder="Password" required autocomplete="new-password"
                class="border border-gray-300 p-2  w-[270px] rounded">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required
                autocomplete="new-password" class="border border-gray-300 p-2 mb-[20px] w-[270px] rounded">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            <div>
                <button type="submit" class="brown-bg text-white p-2 rounded w-[100px] cursor-pointer">Sign Up</button>
            </div>


            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

            </div>
        </form>
    </div>

@endsection
