<!-- APP-CONFIGURATION -->
<div class="thirdparty">
    <div class="thirdparty-header">
        <div class="titlebox">
            <figure class="icon">
                <img src="{{ asset('public/assets/img/appconfig.svg') }}" alt="adaptation-icon" class="img-fluid" />
            </figure>

            <h5 class="configtitle">{{ trans('app_configuration') }}</h5>
        </div>
    </div>

    <div class="thirdparty-body">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('app_version') }}</h5>
            </div>
            @php($recaptcha_config = MyApp::getConfig('app-configuration', true))
            <form action="{{route('configuration.update',['language'=>app()->getLocale(),'tab'=>"app-configuration",'type'=>"3rdparty"])}}" method="post">
                @csrf
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">									
                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="versionandroid" class="inputlabel">
                                        {{ trans('min_version_for_android') }}
                                    </label>
                                    <input type="text" id="versionandroid" class="inputfield" name="value[android_min_version]" value="{{$recaptcha_config?->config_value['android_min_version']??''}}" placeholder="1.0.0"/>
                                </div>

                                <div class="inputbox">
                                    <label for="iosversion" class="inputlabel">
                                        {{ trans('min_version_for_ios') }}
                                    </label>
                                    <input type="text" id="iosversion" class="inputfield" name="value[ios_min_version]" value="{{$recaptcha_config?->config_value['ios_min_version']??''}}" placeholder="1.0.0"/>
                                </div>
                                
                                <div class="configbox mt-4">
                                    <p class="configtext">
                                        {{ trans('if_there_is_any_update_available_in_the_admin_panel_and_for_that_the_previous_app_will_not_work_you_can_force_the_customer_from_here_by_providing_the_minimum_version_for_the_force_update_that_means_if_a_customer_has_an_app_below_this_version_the_customers_must_need_to_update_the_app_first_if_you_do_not_need_a_force_update_just_insert_here_Zero_and_ignore_it') }}
                                    </p>
                                </div>
                                <div class="form-group p-2 d-flex justify-content-end">
                                    <button class="btn btn-primary" type="submit">{{trans('submit')}}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>