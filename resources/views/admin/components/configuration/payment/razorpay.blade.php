<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $razorpay_key }}",
        "amount": "{{ $enrollment->amount * 100 }}",
        "currency": MyApp::getCurrency(),
        "name": "{{ env('APP_NAME') }}", //your business name
        "image": "{{ MyApp::getBuseinessLogo() }}",
        "order_id": "{{ $orderData->id }}", //This is a sample Order ID. Pass the `id` obtained in the response of Step 1
        "callback_url": "{{ $redirectUrl }}",
        "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
            "name": "{{ auth()->user()->name }}", //your customer's name
            "email": "{{ auth()->user()->email ?? '' }}",
            // "contact": "9000090000" //Provide the customer's phone number for better conversion rates 
        },
        "notes": {
            "user_id": "{{ auth()->id() }}"
        },
        "theme": {
            "color": "#ff7529"
        }
    };
    var rzp1 = new Razorpay(options);

    $(document).ready(function() {
        rzp1.open();
        e.preventDefault();
    });
    $('#modal-close').click(function() {
        window.location = "{{ $redirectUrl }}";
    });
</script>
