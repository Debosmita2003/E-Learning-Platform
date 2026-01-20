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
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

		<link rel="stylesheet" href="{{ asset('css/registration.css') }}">
	<title>Registration</title>
</head>
<body>
	<div class="container">
		<h3 class="hdr">Sign up here! </h3>
		<form action="{{Route('store')}}" method="POST" class="needs-validation" id="SignupForm">
			@csrf
			<div class="form-floating mb-4">
				<input type="text" class="form-control text-dark" name="name" id="name" placeholder="Your name" style="border-radius: 50px;">
				<label for="floatingInput">Full Name</label>
				<h5 id="namecheck" style="color: red; font-weight: bold;"></h5>
			</div>
			<div class="form-floating mb-4">
				<input type="email" class="form-control text-dark" name="email" id="email" placeholder="name@example.com" style="border-radius: 50px;">
				<label for="floatingInput">Email address</label>
				<h5 id="emailcheck" style="color: red; font-weight: bold;"></h5>
			</div>
			<div class="form-floating mb-4">
				<input type="number" class="form-control text-dark" name="phone" id="phone" placeholder="Phone number" oninput="if(this.value.length > 10) this.value = this.value.slice(0,10);" style="border-radius: 50px;">
				<label for="floatingInput">Phone number</label>
				<h5 id="phonecheck" style="color: red; font-weight: bold;"></h5>
			</div>
			<div class="form-floating mb-4">
				<input type="password" class="form-control text-dark" name="password" id="password" placeholder="Password" style="border-radius: 50px;">
				<label for="floatingPassword">Password</label>
				<h5 id="passwordcheck" style="color: red; font-weight: bold;"></h5>
			</div>
			
			<div class="mb-5">
				<select class="form-floating form-select fw-bold" id="join_as" name="join_as" aria-label="Default select example" style="border-radius: 50px;">
					<option selected disabled>Want to join as</option>
					<option value="learner">Learner</option>
					<option value="creator">Creator</option>
				</select>
				<h5 id="joinascheck" style="color: red; font-weight: bold;"></h5>
			</div>

			<div class="mb-4">
				<input type="submit" class="form-control" id="signup-btn" value="Sign Up" style="border-radius: 50px;">
			</div>
			
		</form>

		{{-- <p class="text-center or mb-4 text-light">OR</p> --}}

		{{-- <div class="mb-3 google">
			<form action="{{route('google.redirect')}}" method="GET">
				<input type="submit" class="form-control" id="google-signup-btn" value="Sign Up with Google" style="border-radius: 50px;">
				<span><img src="common_images/google.png" alt="google" id="google"></span>
			</form>
		</div> --}}

		<div class="col-7 m-auto">
			<h6 class="text-center">Already a member? <a href="{{ Route('login') }}">Login</a></h6>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

	<script>
        $(document).ready(function () {
			$("#namecheck").hide();
			$("#emailcheck").hide();
			$("#phonecheck").hide();
            $("#passwordcheck").hide();
			$("#joinascheck").hide();

			$("#phone").on("input", function () {
                let PhoneDigits = this.value.replace(/\D/g, "");

                if (PhoneDigits > 10) {
                    PhoneDigits = PhoneDigits.slice(0, 10);
                }

                this.value = PhoneDigits;
            });

            $("#SignupForm").submit(function (event) {
                let isValid = true;
                let firstInvalidField = null;
                
				if (!validateName()) {
					firstInvalidField = $("#name");
                    isValid = false;
                    event.preventDefault();
        			firstInvalidField.focus();
        			return false;
                }

				if (!validateEmail()) {
                    firstInvalidField = $("#email");
					isValid = false;
					event.preventDefault();
					firstInvalidField.focus();
					return false;
                }

				if (!validatePhone()) {
                    firstInvalidField = $("#phone");
					isValid = false;
					event.preventDefault();
					firstInvalidField.focus();
					return false;
                }

                if (!validatePassword()) {
                    firstInvalidField = $("#password");
					isValid = false;
					event.preventDefault();
					firstInvalidField.focus();
					return false;
                }

				if (!validateJoinAs()) {
                    firstInvalidField = $("#join_as");
					isValid = false;
					event.preventDefault();
					firstInvalidField.focus();
					return false;
                }

            });

			function validateName() {
                let NameValue = $("#name").val();

                if (NameValue.trim() === "") {
                    $("#namecheck").html("Please enter a valid name").show();
                    $("#name").css("border-color", "red");
                    return false;
                }

                else {
                    $("#namecheck").hide();
                    $("#name").css("border-color", "#ffffff38");
                    return true;
                }
            }

            function validateEmail() {
                let EmailValue = $("#email").val();
                let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (EmailValue.trim() === "") {
                    $("#emailcheck").html("Please enter a valid email").show();
                    $("#email").css("border-color", "red");
                    return false;
                }
                else if (!regex.test(EmailValue)) {
                    $("#emailcheck").html("Please enter a valid email").show();
                    $("#email").css("border-color", "red");
                    return false;
                }
                else {
                    $("#emailcheck").hide();
                    $("#email").css("border-color", "#ffffff38");
                    return true;
                }
            }

			function validatePhone() {
                let PhoneValue = $("#phone").val();

                if (PhoneValue.trim() === "") {
                    $("#phonecheck").html("Please enter a valid phone number").show();
                    $("#phone").css("border-color", "red");
                    return false;
                }
                else if (PhoneValue.length < 10) {
                    $("#phonecheck").html("Please enter 10 digits phone number").show();
                    $("#phone").css("border-color", "red");
                    return false;
                }
                else {
                    $("#phonecheck").hide();
                    $("#phone").css("border-color", "#ffffff38");
                    return true;
                }
            }

			function validatePassword() {
                let PasswordValue = $("#password").val();

                if (PasswordValue.trim() === "") {
                    $("#passwordcheck").html("Please enter valid password").show();
                    $("#password").css("border-color", "red");
                    return false;
                }

                else {
                    $("#passwordcheck").hide();
                    $("#password").css("border-color", "#ffffff38");
                    return true;
                }
            }

			function validateJoinAs() {
                let JoinAsValue = $("#join_as").val();

                if (!JoinAsValue || JoinAsValue.trim() === "") {
                    $("#joinascheck").html("Please choose a valid role").show();
                    $("#join_as").css("border-color", "red");
                    return false;
                }
                else {
                    $("#joinascheck").hide();
                    $("#join_as").css("border-color", "#ffffff38");
                    return true;
                }
            }
        });
    </script>
	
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
</html>