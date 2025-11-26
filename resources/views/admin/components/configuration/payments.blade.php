<!-- PAYMENT-GETWAY -->
<div class="thirdparty mb-0">
    <div class="thirdparty-header">
        <div class="titlebox">
            <figure class="icon">
                <img src="{{ asset('public/assets/img/payment-gateway.svg') }}" alt="payment-gateway" class="img-fluid" />
            </figure>

            <h5 class="configtitle">{{ trans('payment_gateway_setup') }}</h5>
        </div>
    </div>

    {{-- <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('paytm_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/paytm.svg') }}" alt="brand-logo" class="img-fluid" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'paytm', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('paytm', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('paytm') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="merchantkey" class="inputlabel">
                                        {{ trans('merchant_key') }}
                                    </label>
                                    <input type="text" id="merchantkey" class="inputfield"
                                        placeholder="{{ trans('enter_merchant_key') }}" name="value[merchant_key]"
                                        value="{{ $config?->config_value['merchant_key'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="merchantid" class="inputlabel">
                                        {{ trans('merchant_id') }}
                                    </label>
                                    <input type="text" id="merchantid" class="inputfield"
                                        placeholder="{{ trans('enter_merchant_id') }}" name="value[merchant_id]"
                                        value="{{ $config?->config_value['merchant_id'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="weblink" class="inputlabel">
                                        {{ trans('merchant_website_link') }}
                                    </label>
                                    <input type="text" id="weblink" class="inputfield"
                                        placeholder="{{ trans('enter_merchant_website_link') }}" name="value[merchant_website_link]"
                                        value="{{ $config?->config_value['merchant_website_link'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield"
                                        placeholder="{{ trans('enter_payment_gateway_title') }}" name="value[title]"
                                        value="{{ $config?->config_value['title'] }}" />
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">{{ trans('submit') }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}

    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('stripe_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/stripe.svg') }}" alt="brand-logo" class="img-fluid" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'stripe', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('stripe', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('stripe') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="publishablekey" class="inputlabel">
                                        {{ trans('publishable_key') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_publishable_key') }}" name="value[publishable_key]"
                                        value="{{ $config?->config_value['publishable_key'] ?? ''}}" />
                                </div>

                                <div class="inputbox">
                                    <label for="secret_key" class="inputlabel">
                                        {{ trans('secret_key') }}
                                    </label>
                                    <input type="text" id="secret_key" class="inputfield"
                                        placeholder="{{ trans('enter_secret_key') }}" name="value[secret_key]"
                                        value="{{ $config?->config_value['secret_key'] ?? ''}}" />
                                </div>

                                {{-- <div class="inputbox">
                                    <label for="weblink" class="inputlabel">
                                        {{ trans('merchant_website_link') }}
                                    </label>
                                    <input type="text" id="weblink" class="inputfield" placeholder="{{ trans('enter_merchant_website_link') }}" name="value[merchant_website_link]" value="{{$config?->config_value['merchant_website_link']}}"/>
                                </div> --}}

                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield"
                                        placeholder="{{ trans('enter_payment_gateway_title') }}" name="value[title]"
                                        value="{{ $config?->config_value['title'] ?? ''}}" />
                                </div>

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

    <!--  ====================== Paypal Starts =============================   -->
    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('paypal_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/paymentGateways/paypal.png') }}" alt="brand-logo"
                        class="img-fluid float-end" width="15%" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'paypal', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('paypal', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('paypal') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="paypal_client_id" class="inputlabel">
                                        {{ trans('client_id') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_client_id') }}" name="value[paypal_client_id]"
                                        value="{{ $config?->config_value['paypal_client_id'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="paypal_client_secret" class="inputlabel">
                                        {{ trans('client_secret') }}
                                    </label>
                                    <input type="text" id="paypal_client_secret" class="inputfield"
                                        placeholder="{{ trans('enter_client_secret') }}" name="value[paypal_client_secret]"
                                        value="{{ $config?->config_value['paypal_client_secret'] }}" />
                                </div>

                                {{-- <div class="inputbox">
                                    <label for="weblink" class="inputlabel">
                                        {{ trans('merchant_website_link') }}
                                    </label>
                                    <input type="text" id="weblink" class="inputfield" placeholder="{{ trans('enter_merchant_website_link') }}" name="value[merchant_website_link]" value="{{$config?->config_value['merchant_website_link']}}"/>
                                </div> --}}

                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield"
                                        placeholder="{{ trans('enter_payment_gateway_title') }}" name="value[title]"
                                        value="{{ $config?->config_value['title'] }}" />
                                </div>
                                <div class="inputbox">
                                    <label for="payment_type" class="inputlabel">
                                        {{ trans('payment_type') }}
                                    </label>
                                    <input type="text" id="payment_type" class="inputfield"
                                        placeholder="{{ trans('sandbox_live') }}" name="value[payment_type]"
                                        value="{{ $config?->config_value['payment_type'] }}" />
                                </div>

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
    <!--  ====================== Paypal Ends =============================   -->

    <!--  ====================== sslcommerz  Starts =============================   -->
    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('sslcommerz_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/paymentGateways/sslcommerz.png') }}" alt="brand-logo"
                        class="img-fluid float-end" width="15%" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'sslcommerz', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('sslcommerz', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('sslcommerz') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="sslcommerz_store_id" class="inputlabel">
                                        {{ trans('store_id') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_store_id') }}" name="value[sslcommerz_store_id]"
                                        value="{{ $config?->config_value['sslcommerz_store_id'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="sslcommerz_store_password" class="inputlabel">
                                        {{ trans('store_password') }}
                                    </label>
                                    <input type="text" id="sslcommerz_store_password" class="inputfield"
                                        placeholder="{{ trans('enter_store_password') }}" name="value[sslcommerz_store_password]"
                                        value="{{ $config?->config_value['sslcommerz_store_password'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield"
                                        placeholder="{{ trans('enter_payment_gateway_title') }}" name="value[title]"
                                        value="{{ $config?->config_value['title'] }}" />
                                </div>
                                <div class="inputbox">
                                    <label for="payment_type" class="inputlabel">
                                        {{ trans('payment_type') }}
                                    </label>
                                    <input type="text" id="payment_type" class="inputfield"
                                        placeholder="{{ trans('sandbox_live') }}" name="value[payment_type]"
                                        value="{{ $config?->config_value['payment_type'] }}" />
                                </div>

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
    <!--  ====================== sslcommerz Ends =============================   -->

    <!--  ====================== Mollie  Starts =============================   -->
    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('mollie_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/paymentGateways/mollie.png') }}" alt="brand-logo"
                        class="img-fluid float-end" width="15%" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'mollie', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('mollie', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('mollie') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">
                                <div class="inputbox">
                                    <label for="mollie_key" class="inputlabel">
                                        {{ trans('mollie_key') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_mollie_key') }}" name="value[mollie_key]"
                                        value="{{ $config?->config_value['mollie_key'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield" placeholder="{{ trans('enter_payment_gateway_title') }}"
                                        name="value[title]" value="{{ $config?->config_value['title'] }}" />
                                </div>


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
    <!--  ====================== Mollie  Ends =============================   -->

    <!--  ====================== Flutterwave  Starts =============================   -->
    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('flutterwave_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/paymentGateways/flutterwave.png') }}" alt="brand-logo"
                        class="img-fluid float-end" width="15%" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'flutterwave', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('flutterwave', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('flutterwave') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">

                                <div class="inputbox">
                                    <label for="flutterwave_public_key" class="inputlabel">
                                        {{ trans('flutterwave_public_key') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_flutterwave_public_key') }}" name="value[flutterwave_public_key]"
                                        value="{{ $config?->config_value['flutterwave_public_key'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="flutterwave_secret_key" class="inputlabel">
                                        {{ trans('flutterwave_secret_key') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_flutterwave_secret_key') }}" name="value[flutterwave_secret_key]"
                                        value="{{ $config?->config_value['flutterwave_secret_key'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="flutterwave_encryption_key" class="inputlabel">
                                        {{ trans('flutterwave_encryption_key') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_flutterwave_encryption_key') }}" name="value[flutterwave_encryption_key]"
                                        value="{{ $config?->config_value['flutterwave_encryption_key'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="flutterwave_currency" class="inputlabel">
                                        {{ trans('flutterwave_currency') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_flutterwave_currency') }}" name="value[flutterwave_currency]"
                                        value="{{ $config?->config_value['flutterwave_currency'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield"
                                        placeholder="{{ trans('enter_payment_gateway_title') }}" name="value[title]"
                                        value="{{ $config?->config_value['title'] }}" />
                                </div>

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
    <!--  ====================== Flutterwave  Ends =============================   -->

    <!--  ====================== Flutterwave  Starts =============================   -->
    <div class="thirdparty-body card pt-2">
        <div class="thirdpartydetail">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="partitle">{{ trans('razorpay_setup') }}</h5>

                <figure class="brandlogo">
                    <img src="{{ asset('public/assets/img/paymentGateways/razorpay.png') }}" alt="brand-logo"
                        class="img-fluid float-end" width="15%" />
                </figure>
            </div>
            <form
                action="{{ route('configuration.update', ['language' => app()->getLocale(), 'tab' => 'razorpay', 'type' => 'payment_settings']) }}"
                method="post">
                @csrf
                @php($config = MyApp::getConfig('razorpay', true))
                <div class="thirdpartydetail-body">
                    <div class="configdescription p-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="configdesctitle">{{ trans('razorpay') }}</h5>
                            <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                                <input type="checkbox" class="form-check-input" id="switch-s6" value="1"
                                    name="status" {{ $config?->status ? 'checked' : '' }}>
                                <label class="form-check-label" for="switch-s6"></label>
                            </div>
                        </div>

                        <div class="configdescription-body">
                            <div class="serverkeys">

                                <div class="inputbox">
                                    <label for="razorpay_key" class="inputlabel">
                                        {{ trans('razorpay_key') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_razorpay_key') }}" name="value[razorpay_key]"
                                        value="{{ $config?->config_value['razorpay_key'] }}" />
                                </div>

                                <div class="inputbox">
                                    <label for="razorpay_secret" class="inputlabel">
                                        {{ trans('razorpay_secret') }}
                                    </label>
                                    <input type="text" id="publishablekey" class="inputfield"
                                        placeholder="{{ trans('enter_razorpay_secret') }}" name="value[razorpay_secret]"
                                        value="{{ $config?->config_value['razorpay_secret'] }}" />
                                </div>
                                <div class="inputbox">
                                    <label for="getwaytitle" class="inputlabel">
                                        {{ trans('payment_gateway_title') }}
                                    </label>
                                    <input type="text" id="getwaytitle" class="inputfield" placeholder="{{ trans('enter_payment_gateway_title') }}"
                                        name="value[title]" value="{{ $config?->config_value['title'] }}" />
                                </div>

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
    <!--  ====================== Flutterwave  Ends =============================   -->



</div>
