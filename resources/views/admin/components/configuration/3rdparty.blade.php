<!-- 3RD PARTY -->
<div class="thirdparty">
    <div class="thirdparty-header">
        <div class="titlebox">
            <figure class="icon">
                <img src="{{ asset('public/assets/img/adaptation.svg') }} " alt="adaptation-icon" class="img-fluid" />
            </figure>

            <h5 class="configtitle">{{ trans('3rd_party_management') }}</h5>
        </div>
    </div>

    <div class="thirdparty-body">
        <div class="thirdpartydetail">
            @php($firebase_config = MyApp::getConfig('firebase',true))
            <div class="d-flex flex-column gap-4">
                <h5 class="partitle">{{ trans('firebase_setup') }}</h5>
                <form action="{{route('configuration.update',['language'=>app()->getLocale(),'tab'=>"firebase",'type'=>"3rdparty"])}}" method="post">
                    @csrf
                    <div class="inputbox">
                        <label for="server-key" class="inputlabel">
                            {{ trans('firebase_server_key') }}
                        </label>
                        <input type="text" name="value[server_key]" value="{{$firebase_config?->config_value["server_key"]??''}}" id="server-key" class="inputfield" placeholder="{{ trans('enter_server_key') }}"/>
                    </div>
                    <div class="form-group p-2 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">{{trans('submit')}}</button>
                    </div>
                </form>
            </div>
            
            @php($open_ai_config = MyApp::getConfig('open_ai',true))
            <div class="d-flex flex-column gap-4">
                <h5 class="partitle">{{ trans('open_ai_setup') }}</h5>
                <form action="{{route('configuration.update',['language'=>app()->getLocale(),'tab'=>"open_ai",'type'=>"3rdparty"])}}" method="post">
                    @csrf
                    <div class="inputbox">
                        <label for="server-key" class="inputlabel">
                            {{ trans('open_ai_api_key') }}
                        </label>
                        <input type="text" name="value[server_key]" value="{{$open_ai_config?->config_value["server_key"]??''}}" id="server-key" class="inputfield" placeholder="{{ trans('enter_api_key') }}"/>
                    </div>
                    <div class="form-group p-2 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">{{trans('submit')}}</button>
                    </div>
                </form>
            </div>

            {{-- @php($recaptcha_config = MyApp::getConfig('recaptcha', true))
            <div class="thirdpartydetail-body">
                <div class="configdescription p-0">
                    <form action="{{route('configuration.update',['language'=>app()->getLocale(),'tab'=>"recaptcha",'type'=>"3rdparty"])}}" method="post">
                        @csrf
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('recaptcha_setup') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s4" value="1" name="status" {{$recaptcha_config?->status ? "checked" : ""}}>
                                <label class="form-check-label" for="switch-s4"></label>
                            </div>
                        </div>
                        
                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="site-key" class="inputlabel">
                                        {{ trans('site_key') }}
                                    </label>
                                    <input type="text" id="site-key" class="inputfield" placeholder="{{ trans('enter_site_key') }}" name="value[site_key]" value="{{$recaptcha_config?->config_value['site_key']}}"/>
                                </div>

                                <div class="inputbox">
                                    <label for="secret-key" class="inputlabel">
                                        {{ trans('secret_key') }}
                                    </label>
                                    <input type="text" id="secret-key" class="inputfield" placeholder="{{ trans('enter_secret_key') }}" name="value[secret_key]" value="{{$recaptcha_config?->config_value['secret_key']}}"/>
                                </div>
                            </div>

                            <div class="intro">
                                <div class="intro-header">
                                    <h5 class="introtilte">{{ trans('introductions') }}</h5>
                                </div>

                                <div class="intro-body">
                                    <ol class="introlist">
                                        <li class="introlist-item">
                                            {{ trans('to_get_site_key_and_secret_key_go_to_the_credentials_page') }} (<a href="#" class="link">{{ trans('click_here') }}</a>)
                                        </li>

                                        <li class="introlist-item">
                                            {{ trans('add_domain_for_ex_demo_6amtech_com') }}
                                        </li>
                                        
                                        <li class="introlist-item">
                                            {{ trans('check_in_accept_the_recaptcha_terms_of_service') }}
                                        </li>
                                        
                                        <li class="introlist-item">
                                            {{ trans('press_submit') }}
                                        </li>
                                        
                                        <li class="introlist-item">
                                            {{ trans('copy_site_key_and_secret_key_paste_in_the_input_below_and_save') }}
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            <div class="introthumb">
                                <img src="{{ asset('public/assets/img/intro.png') }}" alt="intro-thumbnail" class="img-fluid"/>
                            </div>
                        </div>

                        <div class="form-group p-2 d-flex justify-content-end">
                            <button class="btn btn-primary" type="submit">{{trans('submit')}}</button>
                        </div>
                    </form>
                </div>
            </div> --}}
        </div>
    </div>
</div>
@include('admin.components.configuration.sms')