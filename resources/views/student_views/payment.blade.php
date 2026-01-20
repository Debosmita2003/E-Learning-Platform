<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
		crossorigin="anonymous"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

	<link rel="stylesheet" href="{{ asset('css/login.css') }}">
	<title>Make Payment</title>
</head>
<body>
	<div class="container">

		<div class="ps-5">
			<h5 class="text-light mb-3">Course: {{$course[0]->title}}</h5>
		
			<div class="d-flex justify-content-between w-75 mb-4">
				<h5 class="text-center text-light mb-4">Course Type: {{$course[0]->course_type}}</h5>
				<h5 class="text-center text-light mb-4">Amount: ₹ 1000</h5>
			</div>
		</div>

		<h3 class="text-center text-light mb-4">Make Your Payment</h3>

		<form action="{{ route('make_payment', ['cid' => $cid]) }}" method="POST" id="payment-form">
			@csrf

			<input type="hidden" name="payment_intent_id" id="payment_intent_id">

			<div class="row mb-5">
				<div class="col-md-6">
					<input type="text" id="owner_name" class="form-control" placeholder="Card Holder Name" required>
				</div>
				<div class="col-md-6">
					<input type="text" id="address-line1" class="form-control" placeholder="Street Address" required>
				</div>
			</div>
			
			<div class="row mb-5">
				<div class="col-md-6">
					<input type="text" id="address-city" class="form-control" placeholder="City" required>
				</div>
				<div class="col-md-6">
					<input type="text" id="address-state" class="form-control" placeholder="State" required>
				</div>
			</div>

			<div class="row mb-5">
				<div class="col-md-6">
					<input type="text" id="address-zip" class="form-control" placeholder="ZIP Code" required>
				</div>
				<div class="col-md-6">
					<input type="text" id="address-country" class="form-control" placeholder="Country" required>
				</div>
			</div>

			<input type='hidden' name='stripeToken' id='stripe-token-id'>                              
            
        	<div class="mb-5">
				<div id="card-element" class="form-control" style="height: 35px"></div>
			</div>

			<button 
				id='pay-btn'
				class="btn btn-success"
				type="submit"
				style="margin-top: 20px; width: 100%;padding: 7px;"
				onclick="createToken()">PAY NOW
			</button>
                        		
		</form>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


	@if (Session::has('success'))
		<script>
			toastr.options = {
				"positionClass": "toast-top-center",
				"progressBar" : true,
				"closeButton" : true
			}
			toastr.success("{{Session::get('success')}}", "Welcome!", {timeOut:2000});
		</script>
	@endif

	@if (Session::has('error'))
		<script>
			toastr.options = {
				"positionClass": "toast-top-center",
				"progressBar" : true,
				"closeButton" : true
			}
			toastr.error("{{Session::get('error')}}", "Oops!!", {timeOut:2000});
		</script>
	@endif
	
</body>

<script src="https://js.stripe.com/v3/"></script>
<script type="text/javascript">
  
    var stripe = Stripe('{{ $stripeKey }}');       // Initializes Stripe with the public Stripe API key
    var elements = stripe.elements();
    var cardElement = elements.create('card');
    cardElement.mount('#card-element');

	const form = document.getElementById('payment-form');

		form.addEventListener('submit', async (e) => {
			e.preventDefault(); // stop form submission
   

        const { error, paymentIntent } = await stripe.confirmCardPayment("{{ $clientSecret }}", {    // $clientSecret is Generated from the PaymentIntent so Stripe can process this specific payment
            payment_method: {
                card: cardElement,
				billing_details: {
				name: document.getElementById('owner_name').value,
					address: {
						line1: document.getElementById('address-line1').value,
						city: document.getElementById('address-city').value,
						state: document.getElementById('address-state').value,
						postal_code: document.getElementById('address-zip').value,
						country: document.getElementById('address-country').value
					}
				}
            }
        });

        if (error) {
            alert(error.message);
        } 
		else if (paymentIntent.status === 'succeeded') {
            document.getElementById('payment_intent_id').value = paymentIntent.id;
			document.getElementById('payment-form').submit();
        }
	});
    
</script>

</html>