<?php

namespace App\Http\Controllers;

use App\Models\Options;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes = Quiz::all();
        return view('main.view_quizzes', ['quizzes' => $quizzes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('main.add_quiz');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // Validate the request data
        $validated = $request->validate([
            'quiz_title' => 'required|string|max:255',
            'quiz_content' => 'required|string',
            'class' => 'required|in:7,8,9,10',
        ]);

        Quiz::create([
            'title' => $validated['quiz_title'],
            'content' => $validated['quiz_content'],
            'class' => $validated['class'],
        ]);

        return redirect()->route('quiz.create')->with('success', 'Quiz created successfully!');
    }
    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quiz $quiz)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        //
    }
}
