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
        $validate = $request->validate([
            'question' => 'required',
            'quiz_id' => 'required',
            'options' => 'required',
        ]);
        // dd($validate);
        $correct = Option::where('question_id', $request->question)
            ->where('correct_option', true)
            ->first();

        $mcq = new Mcq();
        $mcq->user_id = auth()->id();
        $mcq->selected_answer = $validate['options'];
        $mcq->is_correct = ($correct && $validate['options'] == $correct->id);
        if($mcq->save()){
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
