@extends('layout.payment')

@push('css')
    {{-- stripe --}}
    <script src="https://polyfill.io/v3/polyfill.min.js?version=3.52.1&features=fetch"></script>
    <script src="https://js.stripe.com/v3/"></script>
    {{-- stripe --}}
@endpush

@section('content')
    <section class="col-lg-12">
        <div class="checkout_details mt-3">
            <div class="row">
                @if ($payment_config['status'])
                    <div class="col-md-6 mb-4 cursor-pointer">
                        <div class="card">
                            <div class="card-body py-0 h-70px">
                                <button class="btn btn-block click-if-alone" type="button" id="checkout-button">
                                    <img width="200" src="{{ asset('public/assets/img/stripe.svg') }}" />
                                </button>

                                <script type="text/javascript">
                                    // Create an instance of the Stripe object with your publishable API key
                                    var stripe = Stripe('{{ $payment_config->config_value['publishable_key'] }}');
                                    var checkoutButton = document.getElementById("checkout-button");
                                    checkoutButton.addEventListener("click", function() {
                                        fetch("{!! route('stripe.payment', ['enrollment_id' => $enrollment->id]) !!}?callback={{ request()->callback }}", {
                                            method: "GET",
                                        }).then(function(response) {
                                            console.log(response)
                                            return response.text();
                                        }).then(function(session) {
                                            console.log(JSON.parse(session).id)
                                            return stripe.redirectToCheckout({
                                                sessionId: JSON.parse(session).id
                                            });
                                        }).then(function(result) {
                                            if (result.error) {
                                                alert(result.error.message);
                                            }
                                        }).catch(function(error) {
                                            console.error("Error:", error);
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
