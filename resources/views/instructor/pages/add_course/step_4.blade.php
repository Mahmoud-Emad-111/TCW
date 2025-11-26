@section('title', $title)
@section('description', $description)
@extends('layout.instructor')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="shop-breadcrumb">
                <div class="breadcrumb-main">
                    <h4 class="text-capitalize breadcrumb-title">{{ trans('add-new-course') }}</h4>                    
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="px-20 border checkout wizard9 global-shadow pt-sm-50 py-30 mb-30 w-100">
        <div class="row justify-content-center">
            <div class="row justify-content-between">
                <div class="col-lg-3">
                    <div class="checkout-progress-indicator border-color radius-md">
                    <div class="checkout-progress2">
                            <h5 class="mb-15">{{ trans('course-intro') }}</h5>
                            <div class="step completed" id="1">
                                <span class="las la-check"></span>
                                <a href="{{ route('instructor.course.add_course', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                    {{ trans('what-will-learn') }}
                                </a>
                            </div>
                            <div class="step completed mb-50" id="2">
                                <span class="las la-check"></span>
                                <a href="{{ route('instructor.course.add_course.two', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                    {{ trans('course-requirements') }}
                                </a>
                            </div>
                            <h5 class="mb-15">{{ trans('create-course-content') }}</h5>

                            <div class="step completed" id="3">
                                <span class="las la-check"></span>
                                <a href="{{ route('instructor.course.add_course.three', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                    {{ trans('course-information') }}
                                </a>
                            </div>
                            <div class="step current" id="4">
                                <span></span>
                                <span>
                                    {{ trans('course-curriculum') }}
                                </span>
                            </div>
                            <div class="step" id="5">
                                <span></span>
                                <a href="{{ route('instructor.course.add_course.five', ['language' => app()->getLocale(), 'course' => $course_id]) }}">
                                    {{ trans('course-pricing') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="mt-0 shadow-none card checkout-shipping-form px-30 pt-15 pb-30 border-color">
                        <div class="px-0 pb-1 card-header border-bottom-0 pb-sm-0">
                            <h6 class="fw-500">Course Curriculum</h6>
                        </div>
                        <p>Start putting together your course by creating sections, lectures and assignments.</p>

                        @foreach ($course->sections()->with(['assignments', 'quizs', 'lessons'])->get() as $section)
                        <div class="mb-1 card-section">
                            <div>
                                <p class="inline-block">{{ $section->tipic }}</p>
                                <p class="inline-block">{{ $section->description }}</p>
                            </div>
                            {{-- Lecture Section --}}
                            @foreach ($section->lessons as $lesson)
                            <div class="dm-collapse dm-collapse-custom">
                                <div class="card dm-collapse-item">
                                    <div class="dm-collapse-item__header d-flex justify-content-between align-items-center">
                                        <a href="#" class="item-link flex-grow-1" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-body-c-{{ $loop->index }}" aria-expanded="false">

                                            <i class="la la-angle-right"></i>
                                            <h6 class="inline-block custom-margin">Lecture
                                                {{ $loop->iteration }}
                                                </h5>
                                                <h6 class="inline-block">{{ $lesson->lecture_title }}</h6>
                                        </a>
                                        <div class="row justify-content-between">
                                                <div class="col-auto"></div>
                                                <div class="col-auto">
                                                    <span role="button"
                                                        onclick="editModal('{{ route('instructor.course.lesson.show', ['language' => app()->getLocale(), 'lesson' => $lesson->id]) }}', 'edit-assignment-modal','form-parent', title='Edit Lesson')"
                                                        class="inline-block custom-margin px-15 btn-outline-primary"
                                                        title="Edit Lesson">
                                                        <i class="las la-edit fs-16"></i>Edit</span>
                                                    <span role="button"
                                                        onclick="deleteData('delete-lesson-form-{{ $lesson->id }}','Are you sure?','You want to delete this lesson?')"
                                                        class="inline-block custom-margin px-15 btn-outline-danger"
                                                        title="Delete Lesson">
                                                        <i class="las la-trash fs-16"></i>Delete</span>

                                                    <form
                                                        action="{{ route('instructor.course.lesson.destroy', ['language' => app()->getLocale(), 'lesson' => $lesson->id]) }}"
                                                        method="post" id="delete-lesson-form-{{ $lesson->id }}">
                                                        @csrf
                                                        @method('delete')
                                                    </form>
                                                </div>
                                            </div>
                                    </div>
                                    <div id="collapse-body-c-{{ $loop->index }}"
                                        class="collapse dm-collapse-item__body">
                                        <div class="collapse-body-text">
                                            <hr class="custom-hr">
                                            <div>
                                                <p>{{ $lesson->lecture_description }}
                                                </p>
                                            </div>
                                            <hr class="mb-10 custom-hr">
                                            <div class="row justify-content-between">
                                                @if ($lesson->video_resource)
                                                @if ($lesson->video_resource->video_source_type == "upload")
                                                <video width="400" controls {!! !$lesson->video_resource ? 'style="display: none;"' : '' !!}
                                                    id="videoPreview"
                                                    src="{{ $lesson->video_resource ? Storage::url($lesson->video_resource->path) : '' }}"
                                                    controls>
                                                    {{ trans('your_browser_does_not_support_html5_video') }}
                                                </video>
                                                @elseif ($lesson->video_resource->video_source_type == "video_mp4_url")
                                                <video width="400" controls {!! !$lesson->video_resource ? 'style="display: none;"' : '' !!}
                                                    id="videoPreview"
                                                    src="{{ $lesson->video_resource ? $lesson->video_resource->video_link_path : '' }}"
                                                    controls>
                                                    {{ trans('your_browser_does_not_support_html5_video') }}
                                                </video>
                                                @elseif ($lesson->video_resource->video_source_type == "youtube")
                                                <div class="embed-responsive embed-responsive-16by9 w-100 ratio ratio-16x9">
                                                    <iframe width="560" height="315" src="{{$lesson->video_resource->video_link_path}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                </div>
                                                @elseif ($lesson->video_resource->video_source_type == "vimeo")
                                                <div class="embed-responsive embed-responsive-16by9 w-100 ratio ratio-16x9">
                                                    <iframe src="{{$lesson->video_resource->video_link_path}}" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                                                </div>
                                                @endif
                                                @endif

                                                {{-- <div class="col-auto">
                                                    <h6>+Resources</h6>
                                                </div> --}}
                                            </div>

                                            <h6 class="mb-10">Downloadable Materials</h6>
                                            
                                            @if ($lesson->lesson_resource)
                                                <a class="col-auto" href="{{ Storage::url($lesson->lesson_resource->path) }}" target="_blank">
                                                <div class="d-flex align-items-center gap-3"><span class="material-symbols-outlined">folder_open</span> {{ $lesson->lesson_resource->file_name }}</div>
                                                </a>
                                                @endif

                                        </div>
                                    </div>
                                </div>

                            </div>
                            @endforeach


                            {{-- Quiz Section --}}
                            @foreach ($section->quizs as $quiz)
                            <div class="mt-10 mb-20 dm-collapse dm-collapse-custom">
                                <div class="card dm-collapse-item">
                                    <div class="dm-collapse-item__header d-flex justify-content-between align-items-center">
                                        <a href="#" class="item-link flex-grow-1" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-body-quiz-{{ $loop->index }}"
                                            aria-expanded="true">

                                            <i class="la la-angle-right"></i>
                                            <h6 class="inline-block custom-margin">Quiz {{ $loop->iteration }}
                                                </h5>
                                                <h6 class="inline-block">{{ $quiz->quiz_title }}</h6>
                                        </a>
                                        <div class="row justify-content-between">
                                                <div class="col-auto"></div>
                                                <div class="col-auto">
                                                    <span role="button"
                                                        onclick="editModal('{{ route('instructor.course.quiz.show', ['language' => app()->getLocale(), 'quiz' => $quiz->id]) }}', 'edit-assignment-modal','form-parent', title='Edit Quiz')"
                                                        class="inline-block custom-margin px-15 btn-outline-primary"
                                                        title="Edit Quiz">
                                                        <i class="las la-edit fs-16"></i>Edit</span>
                                                    <span role="button"
                                                        onclick="deleteData('delete-quiz-form-{{ $quiz->id }}','Are you sure?','You want to delete this quiz?')"
                                                        class="inline-block custom-margin px-15 btn-outline-danger"
                                                        title="Delete Quiz">
                                                        <i class="las la-trash fs-16"></i>Delete</span>
                                                    <form
                                                        action="{{ route('instructor.course.quiz.destroy', ['language' => app()->getLocale(), 'quiz' => $quiz->id]) }}"
                                                        method="post" id="delete-quiz-form-{{ $quiz->id }}">
                                                        @csrf
                                                        @method('delete')
                                                    </form>
                                                </div>
                                            </div>
                                    </div>
                                    <div id="collapse-body-quiz-{{ $loop->index }}"
                                        class="collapse dm-collapse-item__body">
                                        <div class="collapse-body-text">

                                            <h6 class="inline-block mb-10 custom-margin">
                                                {{ trans('question') }}</h6>
                                            <a href="javascript:showFormModal('{{ route('instructor.course.store-quiz-question', ['language' => app()->getLocale(), 'quiz' => $quiz->id]) }}','question-form','question-modal')"
                                                class="inline-block custom-margin px-15 btn-outline-primary">
                                                </i>{{ trans('new-question') }}</a>

                                            @foreach ($quiz->questions()->get() as $qk=>$question)
                                            <div class="mt-20">
                                                <h6 class="inline-block ">{{ $qk + 1 }}.</h6>
                                                <h6 class="inline-block">{{ $question->question }}</h6>
                                                <span role="button"
                                                    onclick="deleteData('delete-question-form-{{ $question->id }}','Are you sure?','You want to delete this question?')"
                                                    class="inline-block custom-margin px-15 btn-outline-danger"
                                                    title="Delete Question">
                                                    <i class="las la-trash fs-16"></i></span>
                                                <form
                                                    action="{{ route('instructor.course.delete-quiz-question', ['language' => app()->getLocale(), 'quizQuestion' => $question->id]) }}"
                                                    method="post" id="delete-question-form-{{ $question->id }}">
                                                    @csrf
                                                    @method('delete')
                                                </form>
                                            </div>
                                            @foreach ($question->answers['answers'] as $ans)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio"
                                                    name="quiz_question_{{$qk}}" {{$loop->index ==
                                                $question->answers['correct_answer'] ? "checked" :
                                                ""}} disabled>
                                                <label class="form-check-label text-dark">
                                                    {{$ans}}
                                                </label>
                                            </div>

                                            @endforeach
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                            </div>
                            @endforeach

                            @foreach ($section->assignments as $assignment)
                            {{-- Assignment Section --}}
                            <div class="dm-collapse dm-collapse-custom">
                                <div class="card dm-collapse-item">
                                    <div class="dm-collapse-item__header d-flex justify-content-between align-items-center">
                                        <a href="#" class="item-link flex-grow-1" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-body-assignment-{{ $loop->index }}"
                                            aria-expanded="true">

                                            <i class="la la-angle-right"></i>
                                            <h6 class="inline-block custom-margin">Assignmnet
                                                {{ $loop->iteration }}</h5>
                                                <h6 class="inline-block">{{ $assignment->assignment_title }}
                                                </h6>
                                        </a>
                                        <div class="col-auto">
                                                    <span role="button"
                                                        onclick="editModal('{{ route('instructor.course.assignment.show', ['language' => app()->getLocale(), 'assignment' => $assignment->id]) }}', 'edit-assignment-modal','form-parent', title='Edit Assignment')"
                                                        class="inline-block custom-margin px-15 btn-outline-primary"
                                                        title="Edit Assignment">
                                                        <i class="las la-edit fs-16"></i>Edit</span>
                                                    <span role="button"
                                                        onclick="deleteData('delete-assignment-form-{{ $assignment->id }}','Are you sure?','You want to delete this assignment?')"
                                                        class="inline-block custom-margin px-15 btn-outline-danger"
                                                        title="Delete Assignment">
                                                        <i class="las la-trash fs-16"></i>Delete</span>
                                                    <form
                                                        action="{{ route('instructor.course.assignment.destroy', ['language' => app()->getLocale(), 'assignment' => $assignment->id]) }}"
                                                        method="post" id="delete-assignment-form-{{ $assignment->id }}">
                                                        @csrf
                                                        @method('delete')
                                                    </form>
                                                </div>
                                    </div>
                                    <div id="collapse-body-assignment-{{ $loop->index }}"
                                        class="collapse dm-collapse-item__body">
                                        <div class="collapse-body-text">
                                            <hr class="custom-hr">
                                            <div>
                                                <p>{{ $assignment->assignment_description }}</p>
                                            </div>
                                            <hr class="mb-10 custom-hr">
                                            <h6 class="mb-10">Downloadable Materials</h6>
                                            <div class="row justify-content-between">
                                                <div class="col-auto">
                                                    @if ($assignment->assignment_resource)
                                                        <p><a href="{{Storage::url($assignment->assignment_resource->path)}}" target="_blank">{{$assignment->assignment_resource->file_name}}</a></p>
                                                    @endif

                                                    @if ($assignment->assignment_solution)
                                                        <p><a href="{{Storage::url($assignment->assignment_solution->path)}}" target="_blank">{{$assignment->assignment_solution->file_name}}</a></p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            @endforeach
                            <div class="mt-10 card px-30">
                                <div class="mt-10 mb-10">
                                    <a href="javascript:showFormModal('{{ route('instructor.course.store-lecture', ['language' => app()->getLocale(), 'course' => $course->id, 'section' => $section->id]) }}','lecture-form','lecture-modal')"
                                        class="inline-block custom-margin px-15 btn-outline-primary" {{--
                                        data-bs-toggle="modal" data-bs-target="#new-member" --}}>
                                        <i class="las la-plus fs-16"></i>Add Lesson</a>

                                    <a href="javascript:showFormModal('{{ route('instructor.course.store-quiz', ['language' => app()->getLocale(), 'course' => $course->id, 'section' => $section->id]) }}','quiz-form','quiz-modal')"
                                        class="inline-block custom-margin px-15 btn-outline-primary">
                                        <i class="las la-plus fs-16"></i>Add Quiz</a>

                                    <a href="javascript:showFormModal('{{ route('instructor.course.store-assignment', ['language' => app()->getLocale(), 'course' => $course->id, 'section' => $section->id]) }}','assignment-form','assignment-modal')"
                                        class="inline-block px-15 btn-outline-primary">
                                        <i class="las la-plus fs-16"></i>Add Assignment</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <div style="text-align: left;">
                            <button data-bs-toggle="modal" data-bs-target="#new-new-section"
                                class="mt-20 btn btn-primary btn-default btn-squared text-capitalize" style="text-align:
                                    left;">
                                <i class="las la-plus fs-16"></i>{{ trans('add-section') }}
                            </button>
                        </div>

                    </div><!-- ends: .card -->
                    <div class="flex-wrap pt-40 button-group d-flex justify-content-end">
                        <a href="{{ $prev_page_url }}"
                            class="m-1 btn btn-primary opacity-75 btn-default btn-squared fw-400 text-capitalize"><i
                                class="las la-arrow-left me-10"></i>Previous</a>
                        <a href="{{ $next_page_url }}"
                            class="m-1 text-white btn btn-primary btn-default btn-squared text-capitalize">Save
                            & Next<i class="ms-10 me-0 las la-arrow-right"></i></a>
                    </div>
                </div><!-- ends: col -->
            </div>
        </div>
    </div>
</div>

<!-- Add_Lecture_Model -->
<div class="modal fade new-member " id="lecture-modal" role="dialog" tabindex="-1" aria-labelledby="lectureLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="lectureLabel">
                    {{ trans('add-video-lesson') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form id="lecture-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-10">
                            <h6 class="inline-block custom-margin">{{ trans('section_1') }}</h6>
                            <h6 class="inline-block">{{ trans('test_section') }}</h6>
                        </div>

                        <div class="mb-10 form-group">
                            <label for="name47">{{ trans('lecture-title') }}</label>
                            <input type="text" class="form-control" id="name47" name="lecture_title" placeholder="{{ trans('enter_new_lecture_title') }}">
                        </div>

                        <div class="mb-20 form-group">
                            <label for="lectureDescription">{{ trans('lecture-description') }}</label>
                            <textarea class="form-control" id="lectureDescription" name="lecture_description" rows="3" placeholder="{{ trans('enter_lecture_description') }}"></textarea>
                        </div>


                        <div class="mb-20 form-group">
                            <label for="video-source">{{ trans('select_video_source') }}</label>
                            <div class="video_source">
                                <select class="js-example-basic-single js-states form-control create" id="video-source" name="video_source_type" data-select2-id="video_source" onchange="toggleVideoSource(this)">
                                    <option value="upload" selected>
                                        {{ trans('upload') }}
                                    </option>
                                    <!-- <option value="youtube">
                                        {{ trans('youtube') }}
                                    </option>
                                    <option value="vimeo">
                                        {{ trans('vimeo') }}
                                    </option> -->
                                    <option value="video_mp4_url">
                                        {{ trans('video_mp4_url') }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="dm-upload upload_section" id="upload_section">
                            <div class="form-group dm-upload__button">
                                <label class="d-block" for="uploadVideo">{{ trans('upload-video') }}</label>
                                <img id="imagePreview" src="" style="width: 100%; height: auto; display: none" alt="img" />
                                <video width="400" controls style="display: none;" id="videoPreview" src="" controls>
                                    {{ trans('your_browser_does_not_support_html5_video') }}
                                </video>
                                <div style="display: none" class="mt-3 progress" style="height: 25px">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 75%; height: 100%">75%</div>
                                </div>
                                <input type="file" name="video_resource" class="form-control" id="browseFile" {{-- onchange="videoFilePreview(this,'videoPreview')" --}}>
                            </div>
                            {{-- <p>{{ trans('note_all_files_should_be_720p_less_than_2GB') }}</p> --}}
                        </div>

                        <div class="mb-10 form-group link_section" id="link_section" style="display: none">
                            <label for="lecture_link">{{ trans('lecture_link') }}</label>
                            <input type="text" class="form-control" id="lecture_link" name="video_link_path" placeholder="{{ trans('enter_lecture_link') }}" disabled>
                        </div>

                        <div class="dm-upload">
                            <div class="form-group dm-upload__button">
                                <label for="uploadVideo">{{ trans('upload-resource-pdf') }}</label>
                                <input type="file" name="upload-2" class="form-control" id="upload-2">
                            </div>
                            {{-- <p>{{ trans('note_all_files_should_be_720p_less_than_2GB') }}</p> --}}
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('add-new-video') }}
                            </button>
                            <button type="button" class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light" data-bs-dismiss="modal">{{ trans('cancel') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Lecture_Model_End -->



<!-- Add_Assignment_Model -->
<div class="modal fade new-member " id="assignment-modal" role="dialog" tabindex="-1" aria-labelledby="assignmentLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="assignmentLabel">
                    {{ trans('add-new-assignment') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form id="assignment-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-10">
                            <h6 class="inline-block custom-margin">Section 1</h6>
                            <h6 class="inline-block">Test Section</h6>
                        </div>

                        <div class="mb-10 form-group">
                            <label for="name47">{{ trans('assignment-title') }}</label>
                            <input type="text" class="form-control" id="name47" name="assignment_title"
                                placeholder="Enter Assignment Title">
                        </div>

                        <div class="mb-20 form-group">
                            <label for="lectureDescription">{{ trans('assignment-desciption') }}</label>
                            <textarea class="form-control" id="lectureDescription" name="assignment_description"
                                rows="3" placeholder="Enter Assignment Description"></textarea>
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{
                                trans('add-new-assignment') }}
                            </button>
                            <button type="button"
                                class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
                                data-bs-dismiss="modal">cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Assignment_Modal_End -->

<!-- Add_Quiz_Model -->
<div class="modal fade new-member " id="quiz-modal" role="dialog" tabindex="-1" aria-labelledby="quizLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="quizLabel">
                    {{ trans('add-new-section') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form id="quiz-form" method="POST">
                        @csrf
                        <div class="mb-10 form-group">
                            <label for="quiz-topic">{{ trans('quiz-title') }}</label>
                            <input type="text" class="form-control" id="quiz-topic" name="quiz_title"
                                placeholder="Enter quiz Title">
                        </div>

                        <div class="mb-20 form-group">
                            <label for="quizDescription">{{ trans('quiz-description') }}</label>
                            <textarea class="form-control" id="quizDescription" rows="3" name="quiz_description"
                                placeholder="Enter quiz Description"></textarea>
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{
                                trans('add-new-quiz') }}
                            </button>
                            <button type="button"
                                class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
                                data-bs-dismiss="modal">cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Quiz_Modal_End -->

<!-- Add_Quiz_Quistion_Model -->
<div class="modal fade new-member " id="question-modal" role="dialog" tabindex="-1" aria-labelledby="quiestionLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="quiestionLabel">
                    {{ trans('add-new-question') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form id="question-form" method="POST">
                        @csrf
                        <div class="mb-10 form-group">
                            <label for="quiz-question">{{ trans('question') }}</label>
                            <input type="text" class="form-control" id="quiz-question" name="question"
                                placeholder="Enter quiz question">
                        </div>
                        <div class="form-row">
                            <div class="form-group col-12">
                                <label for="quiz-question">{{ trans('answer') }}</label>
                            </div>
                            <div class="form-group col-12">
                                <div class="form-check form-check-inline d-flex align-items-center">
                                    <input type="radio" class="align-middle form-check-input"
                                        name="quiz[correct_answer]" value="0">
                                    <input type="text" class="mr-1 form-control" name="quiz[answers][0]"
                                        placeholder="Enter text for Option 1">
                                </div>
                            </div>
                            <div class="form-group col-12">
                                <div class="form-check form-check-inline d-flex align-items-center">
                                    <input type="radio" class="align-middle form-check-input"
                                        name="quiz[correct_answer]" value="1">
                                    <input type="text" class="mr-1 form-control" name="quiz[answers][1]"
                                        placeholder="Enter text for Option 1">
                                </div>
                            </div>
                            <div class="form-group col-12">
                                <div class="form-check form-check-inline d-flex align-items-center">
                                    <input type="radio" class="align-middle form-check-input"
                                        name="quiz[correct_answer]" value="2">
                                    <input type="text" class="mr-1 form-control" name="quiz[answers][2]"
                                        placeholder="Enter text for Option 1">
                                </div>
                            </div>
                            <div class="form-group col-12">
                                <div class="form-check form-check-inline d-flex align-items-center">
                                    <input type="radio" class="align-middle form-check-input"
                                        name="quiz[correct_answer]" value="3">
                                    <input type="text" class="mr-1 form-control" name="quiz[answers][3]"
                                        placeholder="Enter text for Option 1">
                                </div>
                            </div>
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{
                                trans('add-new-quistion') }}
                            </button>
                            <button type="button"
                                class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
                                data-bs-dismiss="modal">cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Quiz_Quistion_Model_End -->

<!-- Add_Section_Model -->
<div class="modal fade new-member " id="new-new-section" role="dialog" tabindex="-1" aria-labelledby="sectionLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="sectionLabel">
                    {{ trans('add-new-section') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form
                        action="{{ route('instructor.course.store-section', ['course' => $course->id, 'language' => app()->getLocale()]) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-10 form-group">
                            <label for="section-topic">{{ trans('section-title') }}</label>
                            <input type="text" class="form-control" id="section-topic" name="topic"
                                placeholder="Enter Section Title">
                        </div>

                        <div class="mb-20 form-group">
                            <label for="sectionDescription">{{ trans('section-desciption') }}</label>
                            <textarea class="form-control" id="sectionDescription" rows="3" name="description"
                                placeholder="Enter Section Description"></textarea>
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{
                                trans('add-new-section') }}
                            </button>
                            <button type="button"
                                class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
                                data-bs-dismiss="modal">cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Section_Model_End -->

<!-- Edit_Assignment_Model -->
<div class="modal fade new-member " id="edit-assignment-modal" role="dialog" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="staticBackdropLabel">
                    {{ trans('add-new-assignment') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal" id="form-parent">

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Edit_Assignment_Modal_End -->

{{--
<!-- Add_Quiz_Model -->
<div class="modal fade new-member " id="quiz-modal" role="dialog" tabindex="-1" aria-labelledby="staticBackdropLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="staticBackdropLabel">
                    {{ trans('add-new-section') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form id="quiz-form" method="POST">
                        @csrf
                        <div class="mb-10 form-group">
                            <label for="quiz-topic">{{ trans('quiz-title') }}</label>
                            <input type="text" class="form-control" id="quiz-topic" name="quiz_title"
                                placeholder="Enter quiz Title">
                        </div>

                        <div class="mb-20 form-group">
                            <label for="quizDescription">{{ trans('quiz-description') }}</label>
                            <textarea class="form-control" id="quizDescription" rows="3" name="quiz_description"
                                placeholder="Enter quiz Description"></textarea>
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{
                                trans('add-new-quiz') }}
                            </button>
                            <button type="button"
                                class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
                                data-bs-dismiss="modal">cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Quiz_Modal_End -->

<!-- Add_Quiz_Quistion_Model -->
<div class="modal fade new-member " id="question-modal" role="dialog" tabindex="-1" aria-labelledby="quiestionLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content radius-xl">
            <div class="modal-header">
                <h6 class="modal-title fw-500" id="quiestionLabel">
                    {{ trans('add-new-question') }}</h6>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('public/assets/img/svg/x.svg') }}" alt="x" class="svg">
                </button>
            </div>
            <div class="modal-body">
                <div class="new-member-modal">
                    <form id="question-form" method="POST">
                        @csrf
                        <div class="mb-10 form-group">
                            <label for="quiz-question">{{ trans('question') }}</label>
                            <input type="text" class="form-control" id="quiz-question" name="question"
                                placeholder="Enter quiz question">
                        </div>

                        <div class="button-group d-flex pt-25">
                            <button type="submit" class="btn btn-primary btn-default btn-squared text-capitalize">{{
                                trans('add-new-quistion') }}
                            </button>
                            <button type="button"
                                class="btn btn-light btn-default btn-squared fw-400 text-capitalize b-light color-light"
                                data-bs-dismiss="modal">cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add_Quiz_Quistion_Model_End --> --}}
@endsection

@push('script')
<script>
    function showFormModal(url, form_id, modal_id) {
        $('#' + form_id).attr('action', url);
        $('#' + modal_id).modal('show');
    }

    $('#edit-assignment-modal').on('shown.bs.modal', function () {
        var initialSource = $('.video-source');
        console.log(initialSource);
        toggleVideoSource(initialSource);
    });

    function toggleVideoSource(element) {
        var $uploadSection = $('.upload_section');
        var $linkSection = $('.link_section');
        if ($(element).val() === 'upload') {
            $uploadSection.show();
            $linkSection.hide();
            $linkSection.find('input').prop('disabled', true);
            $uploadSection.find('input').prop('disabled', false);
        } else {
            $uploadSection.hide();
            $linkSection.show();
            $uploadSection.find('input').prop('disabled', true);
            $linkSection.find('input').prop('disabled', false);
        }
    }
</script>
@endpush