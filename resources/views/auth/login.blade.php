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
	<title>Login</title>
</head>
<body>
	<div class="container">
		<h3 class="hdr">Welcome back  :)</h3>
		<form action="{{ route('login_user')}}" method="post" id="LoginForm">
			@csrf
		<div class="mb-5">
			<div class="input-group">
				<span class="input-group-text" id="addon-wrapping"><i class="fa-solid fa-envelope"></i></span>
				<input type="email" class="form-control" name="email" id="email" placeholder="Email" aria-label="Email" aria-describedby="addon-wrapping">
			</div>
			<h5 id="emailcheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<div class="mb-5">
			<div class="input-group">
				<span class="input-group-text" id="addon-wrapping"><i class="fa-solid fa-lock"></i></span>
				<input type="password" class="form-control" name="password" id="password" placeholder="Password" aria-label="Password" aria-describedby="addon-wrapping">
			</div>
			<h5 id="passwordcheck" style="color: red; font-weight: bold;"></h5>
		</div>

		{{-- <div class="forgot-password mb-5">
			<a href="#">Lost Password?</a>
		</div> --}}

		<div class="mb-4 col-7 m-auto">
			<input type="submit" class="form-control" id="login-btn" value="Login">
		</div>

		{{-- <p class="text-center or mb-4">OR</p> --}}

		{{-- <div class="input-group mb-5 col-6 m-auto">
			<span class="input-group-text"><img src="common_images/google.png" alt="google" style="height: 30px"></span>
			<input type="submit" class="form-control" id="google-login-btn" value="Login with Google">
		</div> --}}

		<div class="mb-2 col-7 m-auto">
			<h6 class="text-center">Not a member? <a href="{{ route('register') }}">SignUp</a></h6>
		</div>
		</form>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

	<script>
        $(document).ready(function () {
			$("#emailcheck").hide();
            $("#passwordcheck").hide();

            $("#LoginForm").submit(function (event) {
                let isValid = true;
                let firstInvalidField = null;
                
				if (!validateEmail()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = $("#email");
                }

                if (!validatePassword()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = $("#password");
                }

				if (!isValid) {
					event.preventDefault();
					firstInvalidField.focus();
					return false;
				}
                
            });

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
        });
    </script>

	@if (Session::has('success'))
		<script>
			toastr.options = {
				"positionClass": "toast-top-center",
				"progressBar" : true,
				"closeButton" : true
			}
			toastr.success("{{Session::get('success')}}", {timeOut:2000});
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
</html>