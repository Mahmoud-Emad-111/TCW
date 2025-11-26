
@extends('layout.app')
@section('content')
<div class="container-fluid">
    <div class="p-3">
        <div class="configurations">
            @include("admin.components.configuration.{$tab}")
        </div>
    </div>
</div>
@endsection

