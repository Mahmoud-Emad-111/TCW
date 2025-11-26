@extends('admin.pages.instructor.instructor_details')
@section('section_details')
    <div class="px-20 userDatatable orderDatatable global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">
        @include('admin.components.enrollments.list', [
            'enrollments' => \App\Models\Enrollment::whereHas(
                'details',
                fn($q) => $q->where('instructor_id', $instructor->id))->paginate(25),
        ])
    </div>
@endsection
