<?php

namespace App\Http\Controllers\Admin;

use App\Models\Quiz;
use App\Models\Course;
use App\Models\Section;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class QuizController extends Controller
{
    public function store(Request $request, Course $course, Section $section)
    {
        $request->validate([
            'quiz_title' => 'required',
            'quiz_description' => 'required'
        ]);
        $quiz = new Quiz();
        $quiz->quiz_title = $request->quiz_title;
        $quiz->quiz_description = $request->quiz_description;
        $quiz->course_id = $course->id;
        $quiz->section_id = $section->id;
        $quiz->save();

        Toastr::success('Quiz added successfully');
        return back();
    }

    public function show(Quiz $quiz)
    {

        return response()->json(['view' => view('admin.components.quiz.form', compact('quiz'))->render()]);
    }

    public function update(Request $request, Quiz $quiz)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
        $request->validate([
            'quiz_title' => 'required',
            'quiz_description' => 'required'
        ]);
        $quiz->quiz_title = $request->quiz_title;
        $quiz->quiz_description = $request->quiz_description;
        $quiz->save();

        Toastr::success('Quiz updated successfully');
        return back();
    }

    public function destroy(Quiz $quiz)
    {
        if (isDemoMode()) {
            Toastr::error(trans('this_change_is_disable_in_demo_server'));
            return redirect()->back();
       } 
       
        $quiz->save();

        Toastr::success('Quiz deleted successfully');
        return back();
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question' => 'required',
            'quiz.answers' => 'array|required',
            'quiz.correct_answer' => 'required'
        ]);
        $question = new QuizQuestion();
        $question->question = $request->question;
        $question->answers = $request->quiz;
        $question->quiz_id = $quiz->id;
        $question->save();

        Toastr::success('Quiz question added successfully');
        return back();
    }

    public function destroyQuestion(QuizQuestion $quizQuestion)
    {
        $quizQuestion->delete();

        Toastr::success('Quiz question added successfully');
        return back();
    }
}
