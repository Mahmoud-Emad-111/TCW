@extends('layout.app')
@section('content')
    <div class="container-fluid">

        <div class="configurations my-50">
            <div class="configuration">
                <div class="configuration-header pt-0">
                    <h1 class="configtitle">{{ trans('configurations') }}</h1>
                </div>

                <div class="configuration-body">
                    <ul class="configurationlist">
                        <li class="configurationlist-item">
                            <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => 'notifications']) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/bell.svg') }}" alt="bell-icon"
                                        class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('notification_management')}}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => '3rdparty']) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/adaptation.svg') }}" alt="adaptation-icon"
                                        class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('3rd_party_management')}}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => 'app-configuration']) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/appconfig.svg') }}" alt="appconfig-icon"
                                        class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('app_configuration')}}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => 'payments']) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/payment-gateway.svg') }}"
                                        alt="payment-gateway-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('payment_gateway_setup')}}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => 'certificate-setup']) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/payment-gateway.svg') }}"
                                        alt="payment-gateway-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('certificate_setup')}}</span>
                            </a>
                        </li>

                        <li class="configurationlist-item">
                            <a href="{{ route('configuration', ['language' => app()->getLocale(), 'tab' => 'social-login']) }}"
                                class="configurationlist-link">
                                <span class="linkicon">
                                    <img src="{{ asset('public/assets/img/payment-gateway.svg') }}"
                                        alt="payment-gateway-icon" class="img-fluid" />
                                </span>

                                <span class="linktext">{{ trans('social_login')}}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
@endsection
