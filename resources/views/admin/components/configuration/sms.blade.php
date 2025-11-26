<!-- TWILIO SETUP -->
<div class="thirdparty">
    {{-- <div class="thirdparty-body">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">Twilio Setup</h5>
                
                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/twilio.svg') }}" alt="brand-logo" class="img-fluid" />
                </figure>
            </div>
            <form action="{{route('configuration.update',['language'=>app()->getLocale(),'tab'=>"twilio",'type'=>"sms_settings"])}}" method="post">
                @csrf
                @php($config = MyApp::getConfig('twilio', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">Twilo</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s5" value="1" name="status" {{$config?->status ? "checked" : ""}}>
                                <label class="form-check-label" for="switch-s5"></label>
                            </div>
                        </div>
                        
                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="sid" class="inputlabel">
                                        Sid
                                    </label>
                                    <input type="text" id="sid" class="inputfield" placeholder="Enter Sid" name="value[sid]" value="{{$config?->config_value['sid']}}"/>
                                </div>

                                <div class="inputbox">
                                    <label for="servicesid" class="inputlabel">
                                        Messaging Service sid
                                    </label>
                                    <input type="text" id="servicesid" class="inputfield" placeholder="Enter Messaging Service sid" name="value[service_id]" value="{{$config?->config_value['service_id']}}"/>
                                </div>

                                <div class="inputbox">
                                    <label for="tokenkey" class="inputlabel">
                                        Token
                                    </label>
                                    <input type="text" id="tokenkey" class="inputfield" placeholder="Enter Token" name="value[token_key]" value="{{$config?->config_value['token_key']}}"/>
                                </div>

                                <div class="inputbox">
                                    <label for="fromkey" class="inputlabel">
                                        From
                                    </label>
                                    <input type="text" id="fromkey" class="inputfield" placeholder="Enter From" name="value[from_key]" value="{{$config?->config_value['from_key']}}"/>
                                </div>

                                <div class="inputbox">
                                    <label for="otptemplate" class="inputlabel">
                                        Otp Template
                                    </label>
                                    <input type="text" id="otptemplate" class="inputfield" placeholder="Enter otptemplate" name="value[otp_templete]" value="{{$config?->config_value['otp_templete']}}"/>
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
    </div> --}}
</div>