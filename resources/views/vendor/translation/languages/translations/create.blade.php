@extends('layout.app')
@section('content')

    <div class="panel w-1/2">

        <div class="panel-header">

            {{ trans('add_translation') }}

        </div>

        <form action="{{ route('languages.translations.store', $language) }}" method="POST">

            <fieldset>

                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <div class="panel-body p-4">

                    @include('translation::forms.text', ['field' => 'group', 'label' => trans('group_label'), 'placeholder' => trans('group_placeholder')])
                    
                    @include('translation::forms.text', ['field' => 'key', 'label' => trans('key_label'), 'placeholder' => trans('key_placeholder')])

                    @include('translation::forms.text', ['field' => 'value', 'label' => trans('value_label'), 'placeholder' => trans('value_placeholder')])
                    
                    <div class="input-group">

                        <button v-on:click="toggleAdvancedOptions" class="text-blue">{{ trans('advanced_options') }}</button>

                    </div>

                    <div v-show="showAdvancedOptions">

                        @include('translation::forms.text', ['field' => 'namespace', 'label' => trans('namespace_label'), 'placeholder' => trans('namespace_placeholder')])
                    
                    </div>

  
                </div>

            </fieldset>

            <div class="panel-footer flex flex-row-reverse">

            <button class="btn btn-primary btn-default btn-squared text-capitalize">{{ trans('submit') }}
            </button>

            </div>

        </form>

    </div>

@endsection