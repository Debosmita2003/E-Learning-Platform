@extends('layouts.app')

@push('style')
	<link rel="stylesheet" href="{{asset('css/course_content.css')}}">	
@endpush

@section('content')
@if (count($course_content) > 0)
	<div class="container" id="course_content_header">
		<h3>{{$course_data[0]->title}}</h3>
		<h6>To become skilled in {{$course_data[0]->title}} you have to enroll the course first. Then read the chapters and course material carefully and test yourself by the tasks.</h6>
		
		@if($course_data[0]->course_type == 'Free')
		<form action="{{route('enroll', ['cid' => $course_content[0]->course_id])}}" method="POST">
			@csrf
			<span>
				<Button type="submit" class="btn btn-outline-warning mt-3" @if ($check_enroll) disabled
					style="pointer-events: none; opacity: 0.6; cursor: not-allowed;" @endif><i class="fa-solid fa-hand-pointer fs-5 me-3 mt-1"></i>Enroll The Course</Button>
			</span>
		</form>
		@endif

		@if($course_data[0]->course_type == 'Subscription' || $course_data[0]->course_type == 'Paid')
			<form action="{{route('payment', ['cid' => $course_content[0]->course_id])}}" method="GET">
				@csrf
				<span>
					<Button type="submit" class="btn btn-outline-warning mt-3" @if ($check_enroll) disabled
						style="pointer-events: none; opacity: 0.6; cursor: not-allowed;" @endif><i class="fa-solid fa-hand-pointer fs-5 me-3 mt-1"></i>Enroll The Course</Button>
				</span>
			</form>
		@endif
	</div>

<div class="container" id="course_content_body">

	<div class="accordion accordion-flush p-5" id="accordionExample" @if (!$check_enroll) style="cursor: not-allowed;" @endif>
		@foreach ($course_content as $c)
		<div class="accordion-item mb-4" @if (!$check_enroll) style="pointer-events: none;" @endif>
			<h2 class="accordion-header">
				@php $isUnlocked = in_array($c->id, $unlockedChapterIds); @endphp
				<button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse{{$c->id}}" aria-expanded="false" aria-controls="collapse{{$c->id}}"
					@if(!$isUnlocked) style="pointer-events: none;" @endif>
					<span><b>{{$c->chapter_title}}</b></span>
					@if(!$check_enroll || !$isUnlocked)
					<i class="fa-solid fa-lock ms-4"></i>
					@endif
				</button>
			</h2>
			<div id="collapse{{$c->id}}" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					{!! $c->content !!}

					<p class="h5 mt-5 mb-4 fw-bold">Task of the chapter</p>


					<form action="{{route('learner_answer', ['cid' => $c->course_id, 'chid' => $c->id])}}" class="learner_answer_form" method="get">
						@csrf
					
						@foreach ($questions_options as $question_id => $question)
						@if ($c->id == $question['chapter_id'])
						<div class="mt-5">
							<div class="mb-3">
								<p class="h6 fw-bold">{{$question['question_text']}}</p>
							</div>
							@foreach ($question['options'] as $option)
							<div class="form-check">
								<input class="form-check-input" type="radio" name="learner_ans[{{$question_id}}]"
									id="user_answer_{{ $question_id }}" value="{{ $option }}" style="border: 2px solid black;">
								<label class="form-check-label" for="user_answer_{{ $question_id }}">
									{{ $option }}
								</label>
							</div>
							@endforeach
						</div>
						@endif
						@endforeach
						
						<div class="mt-3 p-3 d-flex justify-content-end">
							<input type="submit" class="btn btn-primary" name="submit" value="Submit Answer">
						</div>
					</form>

				</div>
			</div>
		</div>
		@endforeach

		@if(count($final_quiz_questions_options) > 0)
		<div class="accordion-item mb-4" @if (!$check_enroll) style="pointer-events: none;" @endif>
			<h2 class="accordion-header">
				<button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse" aria-expanded="false" aria-controls="collapse"
					@if(!$unlock_final_quiz) style="pointer-events: none;" @endif>
					<span><b> Quiz </b></span>
					@if(!$check_enroll || !$unlock_final_quiz)
					<i class="fa-solid fa-lock ms-4"></i>
					@endif
				</button>
			</h2>
			<div id="collapse" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					<form action="{{route('final_quiz_answer', ['cid' => $course_content[0]->course_id])}}" method="GET" id="final_quiz_form">
						@csrf
						@foreach ($final_quiz_questions_options as $question_id => $question)
						<div class="mt-5">
							<div class="mb-3">
								<p class="h6 fw-bold">{{$question['question_text']}}</p>
							</div>
							@foreach ($question['options'] as $option)
							<div class="form-check">
								<input class="form-check-input" type="radio" name="learner_ans[{{$question_id}}]"
									id="user_answer_{{ $question_id }}" value="{{ $option }}">
								<label class="form-check-label" for="user_answer_{{ $question_id }}">
									{{ $option }}
								</label>
							</div>
							@endforeach
						</div>
						@endforeach
						<div class="mt-3 p-3 d-flex justify-content-end">
							<input type="submit" class="btn btn-primary" name="submit" value="Submit Answer">
						</div>
					</form>
				</div>
			</div>
		</div>
		@endif


		@if(!empty($course_material) && !empty($course_material->course_content))
		<div class="accordion-item mb-4" @if (!$check_enroll) style="pointer-events: none;" @endif>
			<h2 class="accordion-header">
				<button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse"
					data-bs-target="#collapse_material" aria-expanded="false" aria-controls="collapse_material"
					@if(!$check_enroll) style="pointer-events: none;" @endif>
					<span><b>Course Material</b></span>
					@unless($check_enroll)
					<i class="fa-solid fa-lock ms-4"></i>
					@endunless
				</button>
			</h2>

			<div id="collapse_material" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
				<div class="accordion-body">
					{{-- @if(!empty($course_material) && !empty($course_material->course_content)) --}}
						<h6>To get the Course Material click on this <a
								href="{{asset('storage/' . $course_material->course_content)}}" class="btn btn-warning ms-3"
								target="_blank" @if (!$check_enroll) disabled
								style="pointer-events: none; opacity: 0.6; cursor: not-allowed;" @endif>Download</a>
						</h6>
					{{-- @endif --}}
				</div>
			</div>

		</div>
		@endif

	</div>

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
	const checkBadge = {{ $course_content[0]->check_badge ? '1' : '0' }};

    $(document).ready(function () {
        $('oembed[url]').each(function () {
            const url = $(this).attr('url');
            if (url.includes("youtu.be") || url.includes("youtube.com")) {
                const videoId = url.split('/').pop().split('?')[0];
                const iframe = $('<iframe>', {
                    width: '100%',
                    height: '400',
                    src: 'https://www.youtube.com/embed/' + videoId,
                    frameborder: '0',
                    allowfullscreen: true
                });
                $(this).parent().replaceWith(iframe);
            }
        });

		// $('#learner_answer_form').submit(function (event) {
		// 	if(checkBadge == 1){
        // 	event.preventDefault(); // Prevent form from submitting normally

        // 	// Your form submission logic
		// 	$.ajax({
		// 		type: 'GET',
		// 		url: $(this).attr('action'), // Ensure you're sending to the correct URL
		// 		data: $(this).serialize(), // Serialize the form data
		// 		success: function (response) {
		// 			// Trigger SweetAlert on successful submission
		// 			Swal.fire({
		// 			title: "Congratulations!",
		// 			width: 600,
		// 			padding: "3em",
		// 			color: "#716add",
		// 			});
		// 		}
		// 	});

		// 	}
		// });

		$(".learner_answer_form").on("submit", function (e) {
			let answered = $(this).find("input[type='radio']:checked").length > 0;

			if (!answered) {
				e.preventDefault();
				Swal.fire({
					icon: "error",
					title: "No Answer Selected!",
					text: "Please answer at least one question before submitting.",
					confirmButtonColor: "#3085d6",
				});
			}
		});

		$("#final_quiz_form").on("submit", function (e) {
			let answered = $("input[type='radio']:checked").length > 0;

			if (!answered) {
				e.preventDefault();
				Swal.fire({
					icon: "error",
					title: "No Answer Selected!",
					text: "Please answer at least one question before submitting.",
					confirmButtonColor: "#3085d6",
				});
			}
		});

    });
</script>

@endpush