<form action="{{ route('instructor.course.quiz.update', ['language' => app()->getLocale(), 'quiz' => $quiz->id]) }}"
    method="POST">
    @csrf
    @method('PUT')
    <div class="mb-10 form-group">
        <label for="quiz-topic">{{ trans('quiz-title') }}</label>
        <input type="text" class="form-control" value="{{ $quiz->quiz_title }}" name="quiz_title"
            placeholder="Enter quiz Title">
    </div>

    <div class="mb-20 form-group">
        <label for="quizDescription">{{ trans('quiz-description') }}</label>
        <textarea class="form-control" rows="3" name="quiz_description" placeholder="Enter quiz Description">{{ $quiz->quiz_description }}</textarea>
    </div>

    <div class="button-group d-flex pt-25">
        <button type="submit"
            class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('edit-new-quiz') }}
        </button>
        <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
            data-bs-dismiss="modal">cancel</button>
    </div>
</form>
