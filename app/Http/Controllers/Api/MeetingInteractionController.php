<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LiveQuestion;
use App\Models\PollQuestion;
use App\Models\PollVote;
use Illuminate\Http\Request;
use App\Models\PollOption;

class MeetingInteractionController extends Controller
{
    // --- Instructor Actions ---

    public function storeLiveQuestion(Request $request, \App\Models\Meeting $meeting)
    {
        // $this->authorize('update', $meeting); // Policy check
        $data = $request->validate(['question_text' => 'required|string']);
        $question = $meeting->liveQuestions()->create($data);
        return response()->json($question, 201);
    }

    public function storePoll(Request $request, \App\Models\Meeting $meeting)
    {
        // $this->authorize('update', $meeting); // Policy check
        $data = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255'
        ]);

        $poll = $meeting->pollQuestions()->create(['question_text' => $data['question_text']]);
        foreach ($data['options'] as $optionText) {
            $poll->options()->create(['option_text' => $optionText]);
        }
        return response()->json($poll->load('options'), 201);
    }

    // --- Student Actions ---

    public function submitAnswer(Request $request, LiveQuestion $question)
    {
        $data = $request->validate(['answer_text' => 'required|string']);
        $answer = $question->answers()->updateOrCreate(
            ['user_id' => auth()->id()],
            ['answer_text' => $data['answer_text']]
        );
        return response()->json($answer, 201);
    }
    
     public function getAnswers(Request $request, LiveQuestion $question)
    {
        // --- (اختياري) التحقق من الصلاحية ---
        // تأكد من أن المستخدم (سواء كان طالبًا أو معلمًا) له الحق في رؤية إجابات هذا السؤال
        $meeting = $question->meeting;
        $user = $request->user();
        
        $isInstructor = ($meeting->user_id === $user->id);
        $isEnrolledStudent = $user->enrollments()
            ->whereHas('details', fn ($q) => $q->where('course_id', $meeting->course_id))
            ->whereIn('status', ['enrolled', 'completed'])
            ->exists();

        if (!$isInstructor && !$isEnrolledStudent) {
            return response()->json(['message' => 'You are not authorized to view these answers.'], 403);
        }
        // --- نهاية التحقق من الصلاحية ---

        // جلب الإجابات مع تحميل بيانات المستخدم الذي أجاب
        $answers = $question->answers()
            ->with('user:id,name,image')
            ->latest()
            ->paginate(20);

        return response()->json($answers);
    }
    

 public function submitVote(Request $request, PollQuestion $poll)
    {
        $data = $request->validate([
            'option_id' => 'required|exists:poll_options,id',
        ]);

        $user = $request->user();
        $optionId = $data['option_id'];

        // 1. تأكد من أن الخيار ينتمي إلى هذا الاستطلاع
        $option = PollOption::where('id', $optionId)
                            ->where('poll_question_id', $poll->id)
                            ->firstOrFail();
            
        // 2. ابحث عن تصويت سابق من قبل هذا المستخدم على هذا الخيار المحدد
        $existingVote = PollVote::where('poll_option_id', $optionId)
                                ->where('user_id', $user->id)
                                ->first();

        // ======== المنطق الجديد (Toggle Logic) ========
        if ($existingVote) {
            // -- الحالة الأولى: المستخدم صوّت لهذا الخيار من قبل -> احذف التصويت --
            $existingVote->delete();
            
            return response()->json([
                'message' => 'Vote removed successfully.',
                'action' => 'unvoted',
            ]);
        } else {
            // -- الحالة الثانية: المستخدم لم يصوّت لهذا الخيار -> أضف التصويت --

            // 3. إذا كان الاستطلاع من نوع "اختيار واحد"، احذف أي تصويتات قديمة للمستخدم على نفس الاستطلاع
            if ($poll->type === 'single_choice') {
                $poll->votes()->where('user_id', $user->id)->delete();
            }

            // 4. أنشئ التصويت الجديد
            $newVote = PollVote::create([
                'poll_option_id' => $option->id,
                'user_id' => $user->id,
                'poll_question_id' => $poll->id,
            ]);

            return response()->json([
                'message' => 'Vote submitted successfully.',
                'action' => 'voted',
                'vote' => $newVote,
            ]);
        }
        // ===========================================
    }
    
}