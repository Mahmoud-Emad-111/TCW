@extends('layout.app')

@section('content')

<div class="panel w-1/2">

    <div class="panel-header">

        {{ trans('add_language') }}

    </div>

    <form action="{{ route('languages.store') }}" method="POST">

        <fieldset>

            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="panel-body p-4">

                @include('translation::forms.text', ['field' => 'name', 'label' => trans('language_name'), ])

                @include('translation::forms.text', ['field' => 'locale', 'label' => trans('locale'), ])

            </div>

        </fieldset>

        <div class="panel-footer flex flex-row-reverse">

            <button class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
            </button>

        </div>

    </form>

</div>

@endsection