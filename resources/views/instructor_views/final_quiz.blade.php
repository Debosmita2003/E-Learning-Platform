@extends('layouts.app')
@push('style')
<link rel="stylesheet" href="{{ asset('css/create_course.css') }}" />
@endpush
@section('content')


<div class="container mt-5 mb-5 p-5" id="create_course_form">
	<h3 class="text-dark fw-bold">Final Quiz</h3>
	<h5 class="text-dark fw-bold">Add a final quiz for the course</h5>
	<hr class="d-none d-md-block" style="border: none; height: 2px; background-color: black;" />

	<form action="{{route('store_final_quiz', ['cid' => $cid])}}" method="POST">
		@csrf
		<div class="d-flex justify-content-between mb-4">
			<input class="form-control col-sm-6 question" type="text" placeholder="Write the question here"
				name="questions[0][text]" aria-label="default input example" />
			<input class="form-control col-sm-2 points" type="number" placeholder="Give Point" name="questions[0][points]"
				aria-label="default input example" />
		</div>
		<label for="OptionRange" class="form-label fw-bold fs-5 mb-0">How many Options you want for this
			question?</label>
		<p>You can add maximum 6 options</p>
		<input type="range" class="form-range option-range mb-4" min="2" max="6" value="2" data-question-index="0"
			style="width: 430px; display: block" />

		<div class="options_div mt-3 mb-2"></div>
		<div id="add_question_div"></div>
		<button type="button" class="btn btn-info mt-2" id="add_question">
			Add Question
		</button>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />

		<div class="mt-3 d-flex justify-content-end">
			<input type="submit" class="btn btn-primary" name="submit" value="Save Quiz" />
		</div>
	</form>
</div>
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
	});
</script>
@endpush