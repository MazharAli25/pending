@extends('layouts.users')
@section('page-title', 'View Question')
@section('content')
    <div class="center flex flex-col items-center justify-center w-screen mt-6">
        <div class="container flex justify-center mb-4">
            <h1 class="text-2xl font-bold mb-4">User Details</h1>
        </div>
        <table class="table-auto w-[400px] border-collapse border border-gray-300 p-4">
            <tbody>
                <tr>
                    <th class="p-4 w-[80px] bg-gray-300">Username</th>
                    <td class="p-4 text-center w-[500px] border-b border-gray-300">{{ $user->name }}</td>
                </tr>
                <tr>
                    <th class="p-4 w-[80px] bg-gray-300">Email</th>
                    <td class="p-4 text-center w-[500px] border-b border-gray-300">{{ $user->email }}</td>
                </tr>
                <tr>
                    <th class="p-4 w-[80px] bg-gray-300">Role</th>
                    <td class="p-4 text-center w-[500px] border-b border-gray-300">{{ $user->role }}</td>
                </tr>
                <tr>
                    <th class="p-4 w-[80px] bg-gray-300">Class</th>
                    <td class="p-4 text-center w-[500px]">{{ $user->class }}</td>
                </tr>
                {{-- <td class="p-4 text-center">{{ $question->quiz->title}}</td>
                <td class="p-4 text-center">{{ $question->question }}</td>
                <td class="p-4 text-center">
                    <a href="{{ route('question.show', $question->id) }}" class="bg-blue-600 p-2 rounded"><i class="fa-solid fa-eye text-white"></i></a>
                    <a href="" class="bg-blue-600 p-2 rounded"><i class="fa-solid fa-pen-to-square text-white"></i></a>
                    <a href="" class="bg-red-700 p-2 rounded"><i class="fa-solid fa-trash-can text-white"></i></a>
                </td> --}}
                {{-- </tr> --}}
    
            </tbody>
        </table>
    </div>

@endsection

