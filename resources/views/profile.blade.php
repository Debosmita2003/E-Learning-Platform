@extends('layouts.app')
@section('content')

<div class="container">
	<h3 class="text-center mb-2">Profile Settings</h3>
	<hr class="border border-black border-2 opacity-150 d-none d-md-block mb-5" />

	<form class="row g-3" action="{{route('update_profile')}}" method="POST" enctype="multipart/form-data" id="ProfileForm">
		@csrf

		@foreach ($user_data as $ud)
			
		<div class="col-md-6">
			<label for="name" class="form-label">Name</label>
			<input type="text" class="form-control" id="name" name="name" value="{{$ud->name}}">
			<h5 id="namecheck" style="color: red; font-weight: bold;"></h5>
		</div>
  
		<div class="col-md-6">
			<label for="phone" class="form-label">Phone Number</label>
			<input type="number" class="form-control" id="phone" name="phone" value="{{$ud->phone}}">
			<h5 id="phonecheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<div class="col-md-6 mt-2">
		  <label for="email" class="form-label">Email</label>
		  <input type="email" class="form-control" id="email" name="email" value="{{$ud->email}}">
		  <h5 id="emailcheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<div class="col-md-6 mt-2">
		  <label for="photo" class="form-label">Profile Photo</label>
		  <input type="file" class="form-control" id="photo" name="photo">
		  @if ($ud->photo != NULL)
		  	<input type="hidden" name="old_photo" value="{{$ud->photo}}">
		  @endif
		  <h5 id="photocheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<div class="col-12 mt-2">
		  <label for="address" class="form-label">Address</label>
		  <input type="text" class="form-control" id="address" name="address" value="{{$ud->address != NULL ? $ud->address : ''}}">
		</div>

		<div class="col-md-6 mt-2">
		  <label for="city" class="form-label">City</label>
		  <input type="text" class="form-control" id="city" name="city" value="{{$ud->city != NULL ? $ud->city : ''}}">
		</div>

		<div class="col-md-4 mt-2">
		  <label for="state" class="form-label">State</label>
		  <input type="text" class="form-control" id="state" name="state" value="{{$ud->state != NULL ? $ud->state : ''}}">
		</div>

		<div class="col-md-2 mt-2">
		  <label for="zip" class="form-label">Zip</label>
		  <input type="number" class="form-control" id="zip" name="zip" value="{{$ud->zip != NULL ? $ud->zip : ''}}">
		  <h5 id="zipcheck" style="color: red; font-weight: bold;"></h5>
		</div>
		
		<div class="col-12 d-flex justify-content-center mt-5">
		  <button type="submit" class="btn btn-primary">Save Changes</button>
		</div>

		@endforeach

	</form>
</div>
</div>

<!-- Footer -->
<footer class="sticky-footer mt-5 text-light">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Your Website {{ date('Y') }}</span>
        </div>
    </div>
</footer>
<!-- End of Footer -->

@endsection

@push('script')

	<script>
        $(document).ready(function () {
			$("#namecheck").hide();
			$("#phonecheck").hide();
			$("#emailcheck").hide();
			$("#photocheck").hide();
            $("#zipcheck").hide();

			$("#phone").on("input", function () {
                let PhoneDigits = this.value.replace(/\D/g, "");
                if (PhoneDigits > 10) {
                    PhoneDigits = PhoneDigits.slice(0, 10);
                }
                this.value = PhoneDigits;
            });

			$("#zip").on("input", function () {
                let ZipDigits = this.value.replace(/\D/g, "");
                if (ZipDigits > 6) {
                    ZipDigits = ZipDigits.slice(0, 6);
                }
                this.value = ZipDigits;
            });

            $("#ProfileForm").submit(function (event) {
                let isValid = true;
                let firstInvalidField = null;
                
				if (!validateName()) {
					firstInvalidField = $("#name");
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

				if (!validateEmail()) {
                    firstInvalidField = $("#email");
					isValid = false;
					event.preventDefault();
					firstInvalidField.focus();
					return false;
                }

				if (!validatePhoto()) {
					firstInvalidField = $("#photo");
					isValid = false;
					event.preventDefault();
					firstInvalidField.focus();
					return false;
				}

                if (!validateZip()) {
                    firstInvalidField = $("#zip");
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

			function validateZip() {
                let zipValue = $("#zip").val();
				let pattern = /^[1-9][0-9]{5}$/;

				if(zipValue.trim() === ""){
					$("#zipcheck").hide();
					return true;
				}
				else if (!pattern.test(zipValue)) {
					$("#zipcheck").html("Please enter a valid 6-digit PIN code").show();
					return false;
				}else{
					$("#zipcheck").hide();
					$("#zip").css("border-color", "#ffffff38");
                    return true;
				}
            }

			function validatePhoto() {
				let PhotoInput = $("#photo")[0];
				let Photofile = PhotoInput.files[0];
				let allowedType = ['image/jpeg', 'image/png'];
				let maxSize = 2 * 1024 * 1024;

				if (!Photofile) {
					$("#photocheck").hide();
					return true;
				}

				else if (!allowedType.includes(Photofile.type)) {
					$("#photocheck").html("Only JPG and PNG file is allowed").show();
					return false;
				}

				else if (Photofile.size > maxSize) {
					$("#photocheck").html("Photo size must be within 5MB").show();
					return false;
				}

				else {
					$("#photocheck").hide();
					return true;
				}
			}
        });
    </script>
	
@endpush