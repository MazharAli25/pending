@extends('layouts.users')
@section('page-title', 'Edit Questions')
@section('content')
    <div class=" w-screen h-screen flex flex-col items-center card p-12 bg-gray-200 rounded-lg ">
        <x-success></x-success>
        <x-err></x-err>
        <x-error></x-error>

        <!-- Main Form -->
        <div class="w-[60vw] h-[70vh] h- flex flex-col shadow-lg mb-4 items-center  bg-white p-6 rounded-lg">
            <h1 class="text-2xl font-bold text-center mb-6 text-gray-700">Edit Question</h1>
            <form class="w-[40vw]" method="POST" action="{{ route('question.update', $question) }}">
                @csrf
                @method('PUT')
                <div class="mb-6 ">
                    <label for="quiz" class="block text-black font-medium mb-2">Quiz</label>
                    <select type="text" id="quiz" name="quiz" class="w-full p-2 border border-gray-300 rounded">
                        <option value="{{ $question->quiz->id }}">{{ $question->quiz->title }}</option>
                        @foreach ($quizzes as $quiz)
                            <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                        @endforeach
                    </select>    
                </div>
                <div class="mb-4">
                    <label for="question" class="block text-black font-medium mb-2">Question</label>
                    <input type="text" id="question" name="question" value="{{ $question->question}}" class="w-full p-2 border border-gray-300 rounded">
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
