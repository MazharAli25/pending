<!-- BACKUP  -->

<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Student;
use App\Models\Mcq;
use App\Models\Option;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes = Quiz::where('class', Auth()->user()->class)->get();
        return view('student.index', ['quizzes' => $quizzes]);
    }



    public function mcqRecord(Request $request, Quiz $quiz)
    {
        $validate= $request->validate([
            'question'=>'required',
            'page'=>'required',
            'quiz_id'=>'required',
            'options'=>'required',
        ]);
        // dd($validate);
        $correct = Option::where('question_id', $request->question)
            ->where('correct_option', true)
            ->first();

        $mcq = new Mcq();
        $mcq->user_id = auth()->id();
        $mcq->selected_answer = $validate['options'];
        $mcq->is_correct = ($correct && $validate['options'] == $correct->id);
        

        $currentPage = $validate['page'];
        $totalPages = Question::where('quiz_id', $validate['quiz_id'])->count();

        if($mcq->save()){
            if ($currentPage < $totalPages) {
                return redirect()->route('student.show', [
                    'quiz' => $validate['quiz_id'],
                    'page' => $currentPage + 1,
                ])->with('success', 'Answer saved, continue to next question.');
            }
            return redirect()->route('student.index')
                ->with('success', 'Quiz completed successfully!');
        }

    }


    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {

        $questions = Question::with('options', 'correctOption')->where('quiz_id', $student->id)->paginate(1);
        return view('student.attend_quiz', ['questions' => $questions]);
    }

    /** 
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
<!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Attempt Quiz</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
    </head>

    <body class="bg-gray-100">

        <div class="max-w-4xl mx-auto mt-10 bg-white shadow-lg rounded-2xl p-8">
            <x-success></x-success>
            <x-err></x-err>
            <x-error></x-error>
            <h1 class="text-3xl font-bold text-center mb-3">{{ ucFirst($questions[0]->quiz->title) }} Basics Quiz</h1>
            <h1 class="text-2xl text-gray-500 font-bold text-center mb-3">Question {{ $questions->currentPage() }} of
                {{ $questions->lastPage() }}</h1>
            <p class="text-gray-600 text-center mb-8">Select the correct answers and click submit when you're done.</p>
            {{-- {{ $questions }} --}}
            <form method="POST" class="form"
                action="{{ route('student.mcqRecord', ['quiz' => $questions[0]->quiz_id]) }}">
                @csrf
                <!-- Question 1 -->
                @if (count($questions) > 0)
                    @foreach ($questions as $question)
                        {{-- {{ $question->options }} --}}
                        <div class="mb-3 pb-6 pl-12">
                            <h2 class="text-lg font-semibold mb-4">{{ $question->question }}</h2>
                            <div class="space-y-3">
                                <input type="hidden" name="question" value="{{ $question->id }}">
                                <input type="hidden" name="page" value="{{ $GET['page'] ?? 1 }}">
                                <input type="hidden" name="quiz_id" value="{{ $question->quiz_id }}">
                                @foreach ($question->options as $option)
                                    <label
                                        class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                                        <input type="radio" name="options" value="{{ $option->id }}"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                        <span>{{ $option->options }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="mb-8 border-b pb-6">
                        <h2 class="text-lg font-semibold mb-4">No questions Found </h2>
                    </div>
                @endif


                {{ $questions->links('pagination') }}

                <!-- Submit -->
                <div class="text-center">
                    {{-- @if ($questions->hasMorePages())
                        <a href="{{ $questions->nextPageUrl() }}"
                            class="next-page px-8 py-3 bg-blue-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                            Next
                        </a>
                        
                    @elseif ($questions->currentPage() == $questions->lastPage())
                        <button type="submit" onclick="<?php $questions->nextPageUrl(); ?>"
                            class="next-page px-8 py-3 bg-green-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-green-700 transition">
                            Finish Quiz
                        </button>
                        
                    @endif --}}
                    {{-- <button type="button" onclick="<?php $questions->nextPageUrl(); ?>"
                        class="px-8 py-3 bg-blue-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                        Submit Quiz
                    </button> --}}
                    <button type="submit"
                        class="px-8 py-3 bg-blue-600 text-white text-lg font-semibold rounded-lg shadow hover:bg-blue-700 transition">Next</button>
                </div>
            </form>
        </div>

        


        <script>
            document.addEventListener("DOMContentLoaded", function() {
            //    let timeLeft = 5; // 1 minute timer

                // show timer on screen
                const timerDisplay = document.createElement("div");
                timerDisplay.className = "fixed top-4 right-4 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg";
                document.body.appendChild(timerDisplay);

                const countdown = setInterval(() => {
                    timerDisplay.textContent = "Time Left: " + timeLeft + "s";
                    timeLeft--;

                    if (timeLeft < 0) {
                        clearInterval(countdown);
                        let quizForm = document.querySelector(".form");

                        if (quizForm) {
                            quizForm.submit();
                        } else {
                            alert("❌ Quiz form not found");
                        }


                        let nextPageLink = document.querySelector(".next-page");

                        if (!nextPageLink) {
                            nextPageLink = Array.from(document.querySelectorAll(".pagination a"))
                                .find(a => a.textContent.trim().toLowerCase() === "next");
                        }

                        if (nextPageLink) {
                            window.location.href = nextPageLink.href;
                        } else {
                            window.location.href = "{{ route('student.index') }}";
                        }
                    }
                }, 1000);
            });
        </script>


    </body>

    </html>
