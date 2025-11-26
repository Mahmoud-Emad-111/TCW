@extends('layout.student')
@section('title', $group->title)

@push('styles') ... @endpush

@section('content')
<div class="page-search-bar"> ... </div>
<h1 class="page-title">Master Mind</h1>

<div class="chat-page">
    <div class="groups-sidebar">
        @php $sidebarGroups = $allGroups->prepend($group); @endphp
        @include('student.pages.master_mind._sidebar_groups', ['groups' => $sidebarGroups, 'activeGroup' => $group])
    </div>
    <div class="chat-main">
        @include('student.pages.master_mind._chat_window', ['group' => $group])
    </div>
</div>
@endsection