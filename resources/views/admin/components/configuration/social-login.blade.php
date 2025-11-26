<!-- PAYMENT-GETWAY -->
<div class="thirdparty mb-0">
    <div class="thirdparty-header">
        <div class="titlebox">
            <figure class="icon">
                <img src="{{ asset('public/assets/img/payment-gateway.svg') }}" alt="payment-gateway" class="img-fluid" />
            </figure>

            <h5 class="configtitle">{{ trans('social_login_setup') }}</h5>
        </div>
    </div>

    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'google_login', 'type' => 'social-login']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('google_login', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('google') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="googleClientId" class="inputlabel">
                                        {{ trans('google_client_id') }}
                                    </label>
                                    <input type="text" id="googleClientId" class="inputfield"
                                        placeholder="{{ trans('enter_google_client_id') }}" name="value[client_id]"
                                        value="{{ $config?->config_value['client_id']??'' }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="GOOGLE_CLIENT_SECRET" class="inputlabel">
                                        {{ trans('google_client_secret') }}
                                    </label>
                                    <input type="text" id="GOOGLE_CLIENT_SECRET" class="inputfield"
                                        placeholder="{{ trans('enter_google_client_secret') }}" name="value[client_secret]"
                                        value="{{ $config?->config_value['client_secret']??'' }}" />
                                </div>
                                <input type="hidden" name="value[redirect]"
                                    value="{{ url('api/auth/social/login/google/callback') }}" />

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">{{ trans('submit') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'facebook_login', 'type' => 'social-login']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('facebook_login', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('facebook') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="FACEBOOK_CLIENT_ID" class="inputlabel">
                                        {{ trans('facebook_client_id') }}
                                    </label>
                                    <input type="text" id="FACEBOOK_CLIENT_ID" class="inputfield"
                                        placeholder="{{ trans('enter_facebook_client_id') }}" name="value[client_id]"
                                        value="{{ $config?->config_value['client_id']??'' }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="FACEBOOK_CLIENT_SECRET" class="inputlabel">
                                        {{ trans('facebook_client_secret') }}
                                    </label>
                                    <input type="text" id="FACEBOOK_CLIENT_SECRET" class="inputfield"
                                        placeholder="{{ trans('enter_facebook_client_secret') }}" name="value[client_secret]"
                                        value="{{ $config?->config_value['client_secret']??'' }}" />
                                </div>
                                <input type="hidden" name="value[redirect]"
                                    value="{{ url('api/auth/social/login/facebook/callback') }}" />

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">{{ trans('submit') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
