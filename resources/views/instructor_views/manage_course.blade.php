@extends('layouts.app') 
@push('style')
<link rel="stylesheet" href="{{ asset('css/create_course.css') }}" />
@endpush 
@section('content')

<form action="{{ route('create_chapter', ['cid' => $cid]) }}" method="POST" enctype="multipart/form-data" id="ManageCourseForm">
	@csrf
	<div class="container mt-5 mb-5 p-5" id="create_course_form">
		<h3 class="text-dark fw-bold">Manage Course</h3>
		<h5 class="text-dark fw-bold">Update course settings and tasks</h5>
		<hr class="d-none d-md-block" style="border: none; height: 2px; background-color: black;" />

		@foreach ($course_data as $cd)

		<div class="row mb-3 pt-4 ps-5">
			<label for="title" class="col-sm-2 col-form-label-lg fw-bold">Thumbnail</label>
			<div class="col-sm-6 mt-2">
				<input type="file" id="thumbnail" class="form-control" name="thumbnail">
				<input type="hidden" name="old_thumbnail" value="{{$cd->thumbnail}}">
			</div>
			<div class="col-sm-2 ps-5">
				<img src="{{ asset('storage/' . $cd->thumbnail) }}" class="card-img-top" alt="thumbnail" style="height: 80px; width:80px;">
			</div>
			<h5 id="thumbnailcheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="row mb-3 ps-5 pt-4">
			<label for="colFormLabel" class="col-sm-2 col-form-label-lg fw-bold">Title</label>
			<div class="col-sm-8">
				<input type="text" class="form-control" name="title" id="title" value="{{ $cd->title }}" />
			</div>
			<h5 id="titlecheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="row mb-3 ps-5 pt-4">
			<label for="colFormLabel" class="col-sm-2 col-form-label-lg fw-bold">Description</label>
			<div class="col-sm-8">
				<textarea class="form-control" name="description" id="description" style="height: 100px">{{ $cd->description }}</textarea>
			</div>
			<h5 id="descriptioncheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="row mb-3 ps-5 pt-4">
			<label for="colFormLabel" class="col-sm-4 col-form-label-lg fw-bold">Course Completion Time</label>
			<div class="col-sm-5">
				<input type="number" class="form-control" name="duration" id="duration"
					value="{{ $cd->duration }}" />
			</div>
			
			<div class="col-auto">
				<span id="passwordHelpInline" class="form-text fw-bold">
					Minutes
				</span>
			</div>
			<h5 id="durationcheck" style="color: red; font-weight: bold;"></h5>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="form-check form-switch" id="badgeCheck">
			<input class="form-check-input" type="checkbox" role="switch" id="check_badge" class="check_badge_course" name="check_badge" value="1"
				{{ $cd->check_badge == 1 ? 'checked' : '' }}>
			<label class="form-check-label fw-bold fs-5" for="switchCheckDefault">Has this Course any Badge?</label>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="mb-3 ps-5 pt-4 pb-4">
			<label for="colFormLabel" class="fs-5 fw-bold">Course Type</label>
			<div class="form-check">
				<input class="form-check-input" type="radio" name="course_type" id="course_type" value="Free"
					{{$cd->course_type == 'Free' ? 'checked' : ''}}>
				<label class="form-check-label" for="course_type">
					Free
				</label>
			</div>
			{{-- <div class="form-check">
				<input class="form-check-input" type="radio" name="course_type" id="course_type" value="Subscription"
					{{$cd->course_type == 'Subscription' ? 'checked' : ''}}>
				<label class="form-check-label" for="course_type">
					Subscription
				</label>
			</div> --}}
			<div class="form-check">
				<input class="form-check-input" type="radio" name="course_type" id="course_type" value="Paid"
					{{$cd->course_type == 'Paid' ? 'checked' : ''}}>
				<label class="form-check-label" for="course_type">
					Paid
				</label>
			</div>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1px; background-color: black;" />

		<div class="row mb-3 ps-5 pt-4 pb-4">
			<label for="title" class="col-sm-2 col-form-label-lg fw-bold">Course Content</label>
			<div class="col-sm-6 mt-2">
				<input type="file" id="course_content" class="form-control" name="course_content">

				@if ($cd->course_content != NULL)
					<input type="hidden" name="old_course_content" value="{{$cd->course_content}}">
				@endif

			</div>
			@if ($cd->course_content != NULL)
			
				<div class="col-sm-2 ps-5 mt-3">
					<a href="{{asset('storage/' . $cd->course_content)}}" target="_blank" class="text-decoration-underline">view content</a>
				</div>

			@endif
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		@endforeach

		<h4 class="text-dark fw-bold mb-2">Add Chapter to The Course</h4>

		<div class="form-check form-switch ps-5" id="badgeCheck">
			<input class="form-check-input check_badge_chapter" type="checkbox" role="switch" id="check_badge_chapter" name="check_badge_chapter" value="1" @if($cd->check_badge == 0) disabled @endif>
			<label class="form-check-label fs-5 fw-bold" for="check_badge">Has this Chapter any Badge?</label>
		</div>

		<div class="row mb-3">
			<label for="badge_upload" class="col-sm-2 col-form-label-lg fw-bold">Badge</label>
			<div class="col-sm-6 mt-2">
				<input type="file" id="badge_upload" class="form-control" name="badge_upload" disabled>
			</div>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 2px; background-color: black;" />
		
		<div class="mb-5 mt-4" id="chapter_content">
			<div class="row mb-3">
				<label for="colFormLabel" class="col-sm-2 col-form-label-lg fw-bold">Chapter Title</label>
				<div class="col-sm-6">
					<input type="text" class="form-control" id="chapter_title" placeholder="Add a Title of the Chapter"
						name="chapter_title" />
				</div>
			</div>
			<textarea class="form-control" placeholder="Write the chapter content here..." id="editor" name="editor" style="height: 100px"></textarea>
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="mb-3">
			<div class="d-flex justify-content-between mb-4">
				<input class="form-control col-sm-6 question" type="text" placeholder="Write the question here"
					name="questions[0][text]" aria-label="default input example" />
				<input class="form-control col-sm-2 points" type="number" placeholder="Give Point"
					name="questions[0][points]" aria-label="default input example" />
			</div>
			<label for="OptionRange" class="form-label fw-bold fs-5 mb-0">How many Options you want for this
				question?</label>
			<p>You can add maximum 6 options</p>
			<input type="range" class="form-range option-range mb-4" min="2" max="6" value="2" data-question-index="0"
				style="width: 430px; display: block" />

			<div class="options_div mt-3 mb-2"></div>
		</div>
		<div id="add_question_div"></div>
		<button type="button" class="btn btn-info mt-2" id="add_question">
			Add Question
		</button>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="mt-3 d-flex justify-content-end">
			<input type="submit" class="btn btn-primary" name="submit" value="Save Course" />
		</div>
	</div>
</form>
</div>
<!-- Footer -->
<footer class="sticky-footer mt-5 text-light">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Your Website 2025</span>
        </div>
    </div>
</footer>
<!-- End of Footer -->
@endsection 
@push('script')

<script>
	
	ClassicEditor.create(document.querySelector("#editor"), {
		ckfinder: {
			uploadUrl: "{{ route('ckeditor_upload') }}?_token={{ csrf_token() }}",
		},
	}).catch((error) => {
		console.error(error);
	});

	$(document).ready(function () {
		let questionIndex = 1; // Counter to keep questions uniquely indexed

		// Add new question block
		$("#add_question").on("click", function () {
			let questionHTML = `
			<div class="mb-3 question-block" data-index="${questionIndex}">
				<div class="d-flex justify-content-end">
					<button type="button" class="btn btn-danger remove-question" style="margin-top: 10%; margin-bottom: 2%">Remove</button>
				</div>
				<div class="d-flex justify-content-between mb-4">
					<input class="form-control col-sm-4 question" type="text" name="questions[${questionIndex}][text]" placeholder="Write the question here">
					<input class="form-control col-sm-2 points" type="number" name="questions[${questionIndex}][points]" placeholder="Give Point">
				</div>
				<label class="form-label fw-bold fs-5 mb-0">How many Options you want for this question?</label>
				<p>You can add maximum 6 options</p>
				<input type="range" class="form-range option-range mb-4" min="2" max="6" value="2" data-question-index="${questionIndex}" style="width: 430px; display: block;">
				<div class="options_div mt-3 mb-2"></div>
			</div>
		`;

			$("#add_question_div").append(questionHTML);

			// Trigger input event to auto-generate 2 default options
			$(`.option-range[data-question-index="${questionIndex}"]`).trigger(
				"input"
			);

			$(".remove-question").on("click", function(){
				$(this).closest(".question-block").remove();
			});

			questionIndex++;
		});

		// Generate options when the range is changed
		$(document).on("input", ".option-range", function () {
			let optionCount = $(this).val();
			let questionIndex = $(this).data("question-index");
			let optionsDiv = $(this).siblings(".options_div");

			optionsDiv.empty();

			for (let i = 0; i < optionCount; i++) {
				optionsDiv.append(`
				<div class="d-flex align-items-center mb-3 gap-3">
					<input type="text" class="form-control col-sm-4 me-3" name="questions[${questionIndex}][options][${i}][text]" placeholder="Option ${i + 1}">
					<div class="form-check form-switch">
						<input class="form-check-input option-single-select" type="checkbox" role="switch" name="questions[${questionIndex}][options][${i}][is_correct]" data-question-index="${questionIndex}">
						<label class="form-check-label">(Right Answer?)</label>
					</div>
				</div>
			`);
			}
		});
		$('.option-range[data-question-index="0"]').trigger("input");

		// Allow only one switch to be checked per question (like a radio group)
		$(document).on('change', '.option-single-select', function () {
			if ($(this).is(':checked')) {
				const questionIndex = $(this).data('question-index');
				// Uncheck all other checkboxes in the same question group
				$(`.option-single-select[data-question-index="${questionIndex}"]`).not(this).prop('checked', false);
			}
		});



		$('#check_badge').on('change', function(){
			if($(this).is(':checked')){
				$('#check_badge_chapter').prop('disabled', false);
			}else{
				$('#check_badge_chapter').prop('disabled', true);
				$('#check_badge_chapter').prop('checked', false);
				$('#badge_upload').prop('disabled', true);
			}
		});

		$('#check_badge_chapter').on('change', function(){
			if($(this).is(':checked')){
				$('#badge_upload').prop('disabled', false);
			}
			else{
				$('#badge_upload').prop('disabled', true);
			}
		});


	});
</script>

<script>
	  $(document).ready(function () {
		$("#thumbnailcheck").hide();
        $("#titlecheck").hide();
        $("#descriptioncheck").hide();
        $("#durationcheck").hide();

          $("#ManageCourseForm").submit(function (event) {
              let isValid = true;
              let firstInvalidField = null;

			if (!validateThumbnail()) {
				firstInvalidField = $("#thumbnail");
				isValid = false;
				event.preventDefault();
				firstInvalidField.focus();
				return false;
			}
              
			if (!validateTitle()) {
				firstInvalidField = $("#title");
				isValid = false;
				event.preventDefault();
				firstInvalidField.focus();
				return false;
			}
			if (!validateDescription()) {
				firstInvalidField = $("#description");
				isValid = false;
				event.preventDefault();
				firstInvalidField.focus();
				return false;
			}
			if (!validateDuration()) {
				firstInvalidField = $("#duration");
				isValid = false;
				event.preventDefault();
				firstInvalidField.focus();
				return false;
			}
          });


          function validateTitle() {
              let titleValue = $("#title").val();

              if (titleValue.trim() === "") {
                  $("#titlecheck").html("Title field is required").show();
                  $("#title").css("border-color", "red");
                  return false;
              }

              else {
                  $("#titlecheck").hide();
                  $("#title").css("border-color", "#ffffff38");
                  return true;
              }
          }

          function validateDescription() {
              let descriptionValue = $("#description").val();

              if (descriptionValue.trim() === "") {
                  $("#descriptioncheck").html("Description field is required").show();
                  $("#description").css("border-color", "red");
                  return false;
              }

              else {
                  $("#descriptioncheck").hide();
                  $("#description").css("border-color", "#ffffff38");
                  return true;
              }
          }

          function validateDuration() {
              let durationValue = $("#duration").val();

              if (durationValue.trim() === "") {
                  $("#durationcheck").html("Duration field is required").show();
                  $("#duration").css("border-color", "red");
                  return false;
              }

              else {
                  $("#durationcheck").hide();
                  $("#duration").css("border-color", "#ffffff38");
                  return true;
              }
          }

          function validateThumbnail() {
			  let ThumbnailInput = $("#thumbnail")[0];
          	  let Thumbnailfile = ThumbnailInput.files[0];
              let allowedType = ['image/jpeg', 'image/png'];
              let maxSize = 5 * 1024 * 1024;

              if (!Thumbnailfile) {
				$("#thumbnailcheck").hide();
				return true;
			}

			  else if (!allowedType.includes(Thumbnailfile.type)) {
                  $("#thumbnailcheck").html("Only JPG and PNG file is allowed").show();
                  return false;
              }

              else if (Thumbnailfile.size > maxSize) {
                  $("#thumbnailcheck").html("Thumbnail size must be within 5MB").show();
                  return false;
              }

              else {
                  $("#thumbnailcheck").hide();
                  return true;
              }
          }
      });
</script>

@endpush