@extends('layouts.app')

@push('style')
	<link rel="stylesheet" href="{{ asset('css/badges.css') }}">
@endpush
@section('content')

@php
    $url = url()->current(); // Or pass a specific URL
    $title = 'Check this out on our website!';
@endphp


<div class="container p-5">
	@if(count($badge_info) > 0)
	<div class="row">

		@foreach ($badge_info as $bi)
			
			<div class="col-md-4 mb-4 d-flex">
				<div class="card w-100 d-flex flex-column h-100">
					<div class="card-header bg-transparent d-flex justify-content-end"><a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($url) }}" target="_blank" class="text-decoration-none text-dark"><i class="fa-solid fa-share-nodes fa-2x"></i></a></div>
					<img src="{{asset('storage/' . $bi->badge)}}" class="card-img-top rounded-circle" alt="badge" style="width: 220px; height: 150px; object-fit: contain; margin: auto; margin-top: 15px;">
					<div class="card-body text-center">
						<h5 class="fw-bold">Congratulations!</h5>
						<p class="card-text">You have successfuly completed <b>{{$bi->chapter_title}}</b> chapter of <b>{{$bi->title}}</b> course</p>
					</div>
				</div>
			</div>

		@endforeach

	</div>

	@else
		<div class="d-flex flex-column align-items-center mt-5">
			<img src="{{asset('storage/common_image/no_data.png')}}" alt="no data found" style="height: 80px; width: 80px;">
			<h1 class="text-white">Oops!!</h1>
			<h3 class="text-white">You did not get any badge till now</h3>
  		</div>
	@endif
</div>

</div>

<!-- Footer -->
<footer class="sticky-footer text-light">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Your Website 2025</span>
        </div>
    </div>
</footer>
<!-- End of Footer -->

@endsection