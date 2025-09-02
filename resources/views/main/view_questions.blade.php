@extends('layouts.users')
@section('page-title', 'View Questions')

@section('content')
<div class="center flex items-center justify-center w-screen mt-6">
    <div class="container">
        <table class="table-auto w-full border-collapse border border-gray-300 p-4">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-4 w-[60px]">ID</th>
              <th class="p-4 w-[320px]">Quiz Name</th>
              <th class="p-4 w-[320px]">Questions</th>
              <th class="p-4 w-[320px]">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($questions as $question )
                <tr class="border-b border-gray-300">
                <td class="p-4 text-center">{{ $question->id }}</td>
                <td class="p-4 text-center">{{ $question->quiz->title}}</td>
                <td class="p-4 text-center">{{ $question->question }}</td>
                <td class="p-4 text-center">
                    <a href="{{ route('question.show', $question->id) }}" class="bg-blue-600 p-2 rounded"><i class="fa-solid fa-eye text-white"></i></a>
                    <a href="{{ route('question.edit', $question->id) }}" class="bg-blue-600 p-2 rounded"><i class="fa-solid fa-pen-to-square text-white"></i></a>
                    <a href="" class="bg-red-700 p-2 rounded"><i class="fa-solid fa-trash-can text-white"></i></a>
                </td>
                </tr>
            @endforeach

          </tbody>
        </table>
    </div>
</div>

@endsection