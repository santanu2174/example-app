<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Razorpay Payment</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Razorpay Payment</div>
                    <div class="card-body text-center">
                         <h4>Total Amount: ${{ $data['total'] / 100 }}</h4>
                         <p>Click the button below to pay with Razorpay.</p>
                         
                         <form action="{{ route('razorpay.success') }}" method="POST" > 
                            <!-- Placeholder action, will update to real callback later -->
                            @csrf
                            <script
                                src="https://checkout.razorpay.com/v1/checkout.js"
                                data-key="{{ env('RAZORPAY_KEY') }}"
                                data-amount="{{ $data['total'] }}"
                                data-currency="INR"
                                data-order_id="{{ $data['order_id'] }}"
                                data-buttontext="Pay Now"
                                data-name="Aduca"
                                data-description="Course Payment"
                                data-prefill.name="{{ $data['name'] }}"
                                data-prefill.email="{{ $data['email'] }}"
                                data-prefill.contact="{{ $data['phone'] }}"
                                data-theme.color="#F37254"
                            ></script>
                         </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
