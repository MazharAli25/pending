@extends('layouts.users')
@section('page-title', 'Edit Questions')
@section('content')
    <div class=" w-screen h-screen flex flex-col items-center card p-12 bg-gray-200 rounded-lg ">
        <x-success></x-success>
        <x-err></x-err>
        <x-error></x-error>

        <!-- Main Form -->
        <div class="w-[60vw] h-[70vh] h- flex flex-col shadow-lg mb-4 items-center  bg-white p-6 rounded-lg">
            <h1 class="text-2xl font-bold text-center mb-6 text-gray-700">Update User</h1>
            <form class="w-[40vw]" method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="name" class="block text-black font-medium mb-2">Username</label>
                    <input type="text" id="name" name="name" value="{{ $user->name}}" class="w-full p-2 border border-gray-300 rounded">
                </div>
                <div class="mb-6 ">
                    <label for="role" class="block text-black font-medium mb-2">Role</label>
                    <select type="text" id="role" name="role" class="w-full p-2 border border-gray-300 rounded">
                        <option value="{{ $user->role }}">{{ $user->role }}</option>
                        <option value="admin">Admin</option>
                        <option value="teacher">Teacher</option>
                        <option value="student">Student</option>
                    </select>    
                </div>
                <div class="mb-6 ">
                    <label for="class" class="block text-black font-medium mb-2">Class</label>
                    <select type="text" id="class" name="class" class="w-full p-2 border border-gray-300 rounded">
                        <option value="{{ $user->class }}">{{ $user->class}}</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                    </select>    
                </div>
                
                <div class="text-center mt-8">
                    <button type="submit" class="btn-primary px-6 py-3 rounded bg-quiz-brown text-white font-medium shadow-md">
                        Update Quiz
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
