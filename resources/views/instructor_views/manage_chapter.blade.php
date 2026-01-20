@extends('layouts.app')
@push('style')
<link rel="stylesheet" href="{{ asset('css/create_course.css') }}" />
@endpush

@section('content')
@if ($chapters->count() > 0)

<div class="container p-5 mb-5 mt-5" id="manage_chapter_form">
	<h3 class="text-dark fw-bold">Manage Chapter</h3>
	<h5 class="text-dark fw-bold">Update chapter settings and tasks</h5>

	<hr class="d-none d-md-block" style="border: none; height: 2px; background-color: black;" />

	<form action="{{ route('manage_chapter', ['cid' => $chapters[0]->course_id]) }}" method="POST" enctype="multipart/form-data">
		@csrf

		@foreach ($chapters as $chapter)

		<div class="form-check form-switch ps-5 pt-2" id="badgeCheck">
			<input class="form-check-input check_badge_chapter" type="checkbox" role="switch" id="check_badge_chapter_{{ $chapter->id }}" name="check_badge_chapter[{{ $chapter->id }}]" value="1" {{$chapter->check_badge == 1 ? 'checked' : ''}}>
			<label class="form-check-label fs-5 fw-bold" for="check_badge">Has this Chapter any Badge?</label>
		</div>

		<div class="row mb-3">
			<label for="badge_upload" class="col-sm-2 col-form-label-lg fw-bold">Badge</label>
			<div class="col-sm-6 mt-2">
				<input type="file" id="badge_upload_{{ $chapter->id }}" class="form-control" name="badge_upload[{{ $chapter->id }}]" @if ($chapter->check_badge == 0) disabled @endif>
				<input type="hidden" name="old_badge_chapter[{{ $chapter->id }}]" value="{{$chapter->badge}}">
			</div>
			@if ($chapter->check_badge == 1)
				<div class="col-sm-2 ps-5">
					<img src="{{ asset('storage/' . $chapter->badge) }}" class="card-img-top" alt="badge" style="height: 80px; width:80px;">
				</div>
			@endif
		</div>

		<hr class="d-none d-md-block" style="border: none; height: 1.5px; background-color: black;" />


		<div class="mb-5 mt-4">
			{{-- Chapter Title --}}
			<div class="row mb-3">
				<label class="col-sm-2 col-form-label-lg fw-bold">Chapter Title</label>
				<div class="col-sm-6">
					<input type="text" class="form-control" name="chapter_title[{{ $chapter->id }}]" value="{{ $chapter->chapter_title }}" />
				</div>
			</div>

			{{-- Chapter Content --}}
			<textarea class="form-control" id="editor{{ $chapter->id }}" name="editor[{{ $chapter->id }}]">{!! $chapter->content !!}</textarea>
			
			{{-- Existing Questions --}}
			@foreach ($chapter->questions as $qIndex => $question)
			<div class="mb-3 question-block mt-2" data-index="{{ $qIndex }}" data-question-id="{{ $question->id }}">
				<div class="d-flex justify-content-end">
					{{-- <form action="{{route('remove_question')}}" method="POST">
						@csrf --}}
						{{-- <input type="hidden" name="questions_to_delete[]" class="delete-marker" value="{{ $question->id }}" /> --}}
						<button type="submit" class="btn btn-danger remove-question" data-existing="true" data-question-id="{{ $question->id }}" style="margin-top: 10%; margin-bottom: 2%">Remove</button>
					{{-- </form> --}}
				</div>
				<div class="d-flex justify-content-between mb-4">
					<input class="form-control col-sm-6" type="text" name="questions[{{ $chapter->id }}][{{ $qIndex }}][text]" value="{{ $question->question_text }}" placeholder="Write the question here">
					<input type="hidden" name="questions[{{ $chapter->id }}][{{ $qIndex }}][id]" value="{{ $question->id }}">
					<input class="form-control col-sm-2" type="number" name="questions[{{ $chapter->id }}][{{ $qIndex }}][points]" value="{{ $question->points }}" placeholder="Give Point">
				</div>

				<label class="form-label fw-bold fs-5 mb-0">How many Options you want for this question?</label>
				<p>You can add maximum 6 options</p>

				<input type="range" class="form-range option-range mb-4" min="2" max="6" value="{{ count($question->options) }}"
					data-chapter-id="{{ $chapter->id }}" data-question-index="{{ $qIndex }}" style="width: 430px; display: block;" />

				<div class="options_div mt-3 mb-2">
			
					@foreach ($question->options as $oIndex => $option)
					<div class="d-flex align-items-center mb-3 gap-3">
						<input type="text" class="form-control col-sm-4 me-3"
							name="questions[{{ $chapter->id }}][{{ $qIndex }}][options][{{ $oIndex }}][text]"
							value="{{ $option->option_text }}"
							placeholder="Option {{ $oIndex + 1 }}">
						<input type="hidden" name="questions[{{ $chapter->id }}][{{ $qIndex }}][options][{{ $oIndex }}][id]" value="{{ $option->id }}">
						<div class="form-check form-switch">
							<input class="form-check-input option-single-select" type="checkbox" role="switch"
								name="questions[{{ $chapter->id }}][{{ $qIndex }}][options][{{ $oIndex }}][is_correct]" data-question-index="{{ $qIndex }}" data-chapter-id="{{ $chapter->id }}"
								{{ $option->is_correct ? 'checked' : '' }}>
							<label class="form-check-label">(Right Answer?)</label>
						</div>
					</div>
					@endforeach

				</div>
			</div>
			@endforeach

			{{-- New Questions Placeholder --}}
			<div id="add_question_div_{{ $chapter->id }}"></div>
			<button type="button" class="btn btn-info mt-2" id="add_question_{{ $chapter->id }}">Add Question</button>

		<hr class="d-none d-md-block" style="border: none; height: 2px; background-color: black;" />
		</div>
		@endforeach

		<div class="mt-3 d-flex justify-content-end">
			<input type="submit" class="btn btn-primary" name="submit" value="Save Chapter" />
		</div>
	</form>
</div>

@else
	<div class="d-flex flex-column align-items-center mt-5">
    <img src="{{asset('storage/common_image/no_data.png')}}" alt="no data found" style="height: 80px; width: 80px;">
    <h1 class="text-white">Oops!!</h1>
    <h3 class="text-white">You did not create any chapter till now for this course</h3>
	<a href="{{ Route('CourseManage', ['cid' => $cid]) }}" class="btn btn-outline-info">Create Chapter Now</a>
  </div>

@endif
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

	document.addEventListener("DOMContentLoaded", function () {
		document.querySelectorAll("textarea[id^='editor']").forEach((editorEl) => {
			ClassicEditor.create(editorEl, {
				ckfinder: {
					uploadUrl: "{{ route('ckeditor_upload') }}?_token={{ csrf_token() }}",
				},
			}).catch((error) => {
				console.error(error);
			});
		});
	});



	$(document).ready(function () {
		let questionCounters = {};

		@foreach ($chapters as $chapter)
			questionCounters[{{ $chapter->id }}] = {{ $chapter->questions->count() }};
		@endforeach

		$(document).on("click", ".remove-question", function () {
		const $button = $(this);
		const $questionBlock = $button.closest(".question-block");

		const isExisting = $button.data("existing") === true || $button.data("existing") === 1;
		const questionId = $button.data("question-id");

		if (isExisting && questionId) {
			const form = $button.closest("form");
			form.append(
				$('<input>', {
					type: 'hidden',
					name: 'questions_to_delete[]',
					value: questionId
				})
			);
		}

		$questionBlock.remove();
	});

		$(document).on("click", "button[id^='add_question_']", function () {

			let chapterId = $(this).attr("id").split('_')[2];

			// Initialize per-chapter question index if not present
			if (!questionCounters[chapterId]) {
				questionCounters[chapterId] = 0;
			}

			let questionIndex = questionCounters[chapterId];

			let questionHTML = `
	<div class="mb-3 question-block" data-index="${questionIndex}">
		<div class="d-flex justify-content-end">
					<button type="button" class="btn btn-danger remove-question" style="margin-top: 10%; margin-bottom: 2%">Remove</button>
		</div>
		<div class="d-flex justify-content-between mb-4">
			<input class="form-control col-sm-4 question" type="text" name="questions[${chapterId}][${questionIndex}][text]" placeholder="Write the question here">
			<input class="form-control col-sm-2 points" type="number" name="questions[${chapterId}][${questionIndex}][points]" placeholder="Give Point">
		</div>
		<label class="form-label fw-bold fs-5 mb-0">How many Options you want for this question?</label>
		<p>You can add maximum 6 options</p>
		<input type="range" class="form-range option-range mb-4" min="2" max="6" value="2"
			data-chapter-id="${chapterId}" data-question-index="${questionIndex}" style="width: 430px; display: block;">
		<div class="options_div mt-3 mb-2"></div>
	</div>
	`;

			$("#add_question_div_" + chapterId).append(questionHTML);

			$(`.option-range[data-chapter-id="${chapterId}"][data-question-index="${questionIndex}"]`).trigger("input");

			questionCounters[chapterId]++;
		});


		// Generate options when the range is changed
		$(document).on("input", ".option-range", function () {
			let optionCount = $(this).val();
			let chapterId = $(this).data("chapter-id");
			let questionIndex = $(this).data("question-index");
			let optionsDiv = $(this).siblings(".options_div");

			optionsDiv.empty();

			for (let i = 0; i < optionCount; i++) {
					optionsDiv.append(`
					<div class="d-flex align-items-center mb-3 gap-3">
						<input type="text" class="form-control col-sm-4 me-3"
							name="questions[${chapterId}][${questionIndex}][options][${i}][text]"
							placeholder="Option ${i + 1}">
						<div class="form-check form-switch">
							<input class="form-check-input option-single-select" type="checkbox" role="switch"
								name="questions[${chapterId}][${questionIndex}][options][${i}][is_correct]" data-question-index="${questionIndex}" data-chapter-id="${chapterId}">
							<label class="form-check-label">(Right Answer?)</label>
						</div>
					</div>
				`);
			}
		});

		

		// Allow only one switch to be checked per question (like a radio group)
		$(document).on('change', '.option-single-select', function () {
			if ($(this).is(':checked')) {
				const questionIndex = $(this).data('question-index');
				const chapterId = $(this).data('chapter-id');

				// Only uncheck others within the same chapter and question
				$(`.option-single-select[data-chapter-id="${chapterId}"][data-question-index="${questionIndex}"]`)
					.not(this)
					.prop('checked', false);
			}
		});

		$(document).on('change', '.check_badge_chapter', function () {
				const chapterId = $(this).attr('id').split('_').pop();
    			const badgeInput = $('#badge_upload_' + chapterId);

				if($(this).is(':checked')){
					badgeInput.prop('disabled', false);
				}
				else{
					badgeInput.prop('disabled', true);
				}
			
			});
	});
</script>
@endpush