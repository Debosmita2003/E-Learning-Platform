@extends('layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/course_list.css') }}">
@endpush


@section('content')

@if ($course_list)
	<div class="container list_course p-5">
		<div class="row mt-5 flex-column align-items-center">
			@foreach ($course_list as $cl)
				<div class="col-md-8 mb-4">
					<div class="card mb-3 h-100 rounded-2 custom-transparent-card">
						<div class="row g-0 h-100">
							<div class="col-md-4">
								<img src="{{asset('storage/' . $cl->thumbnail)}}" class="card-img-top h-100" alt="thumbnail">
							</div>
							<div class="col-md-8 d-flex flex-column">
								<div class="card-body pe-4 flex-grow-1 d-flex flex-column">
									<h5 class="card-title mb-4 fw-bold text-uppercase">{{ $cl->title }}</h5>
									<p class="card-text">{{ $cl->description }}</p>
									<p class="card-text text-success fw-bold">{{ $cl->check_badge == 1 ? 'You will get badge for this course course' : '' }}</p>
									<div class="d-flex justify-content-between">
									<p class="card-text">Duration:- <b>{{ $cl->duration }} Minutes</b></p>
									<p class="card-text text-warning fw-bold"><b>{{ $cl->course_type}} </b></p>
									</div>
									<a href="{{ Route('show_courses', ['cid' => $cl->id]) }}" class="btn btn-outline-light">Learn Now</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			@endforeach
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