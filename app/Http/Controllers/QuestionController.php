<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Mcq;
use App\Models\Option;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizzes = Quiz::get();
        return view('main.add_quest', ['quizzes' => $quizzes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'quiz_id' => 'required',
            'questions' => 'required|array',
            'questions.*.text' => 'required|string',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.correct_option' => 'required|integer|min:1|max:4'
        ]);

        $quizId = $request->quiz_id;

        dd($request->questions);


        foreach ($request->questions as $questionData) {
            // Store correct answers in session
            $correctAnswers = session('correct_answers', []); // get existing, or empty array
            $correctAnswers[$question->id] = $questionData['options'][$questionData['correct_option']];
            session()->put('correct_answers', $correctAnswers);

            // Create question
            $question = Question::create([
                'quiz_id' => $quizId,
                'question' => $questionData['text']
            ]);

            // Create options right away
            foreach ($questionData['options'] as $index => $optionText) {
                if (!empty($optionText)) {
                    Option::create([
                        'question_id' => $question->id,
                        'options' => $optionText,
                        'correct_option' => ($index == $questionData['correct_option'])
                    ]);
                }
            }

            $sessions = [];
            $sessions = session()->put('correct_option', ($index == $questionData['correct_option']));
        }

        
    }


    public function questions()
    {
        $questions = Question::with('quiz')->get();
        return view('main.view_questions', ['questions' => $questions]);
    }


    public function show(Question $question)
    {
        $question = $question->load('quiz');
        return view('main.view_question', ['question' => $question]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        $question = $question->load('quiz');
        $quizzes = Quiz::get();
        return view('main.edit_question', ['question' => $question, 'quizzes' => $quizzes]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        $request->validate([
            'quiz' => 'required',
            'question' => 'required|string',
        ]);

        $question->quiz_id = $request->quiz;
        $question->question = $request->question;
        $question->save();

        return redirect()->route('questions')->with('success', 'Question updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        //
    }
}
