@extends('layouts.users')
@section('page-title', 'View quizs')

@section('content')
<div class="center flex items-center justify-center w-screen mt-6">
    <div class="container">
        <table class="table-auto w-full border-collapse border border-gray-300 p-4">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-4 w-[60px]">ID</th>
              <th class="p-4 w-[320px]">Quiz Title</th>
              <th class="p-4 w-[320px]">Quiz Content</th>
              <th class="p-4 w-[320px]">Class</th>
              <th class="p-4 w-[320px]">Created at</th>
              <th class="p-4 w-[320px]">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($quizzes as $quiz )
                <tr class="border-b border-gray-300">
                <td class="p-4 text-center">{{ $quiz->id }}</td>
                <td class="p-4 text-center">{{ $quiz->title}}</td>
                <td class="p-4 text-center">{{ $quiz->content}}</td>
                <td class="p-4 text-center">{{ $quiz->class}}</td>
                <td class="p-4 text-center">{{ $quiz->created_at->diffForHumans() }}</td>
                {{-- <td class="p-4 text-center">{{ $quiz->quiz }}</td> --}}
                <td class="p-4 text-center">
                    <a href="{{ route('quiz.show', $quiz->id) }}" class="bg-blue-600 p-2 rounded"><i class="fa-solid fa-eye text-white"></i></a>
                    <a href="{{ route('quiz.edit', $quiz->id) }}" class="bg-blue-600 p-2 rounded"><i class="fa-solid fa-pen-to-square text-white"></i></a>
                    <a href="" class="bg-red-700 p-2 rounded"><i class="fa-solid fa-trash-can text-white"></i></a>
                </td>
                </tr>
            @endforeach

          </tbody>
        </table>
    </div>
</div>

@endsection
