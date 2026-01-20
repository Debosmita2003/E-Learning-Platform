@extends('layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/create_course.css') }}">
@endpush

@section('content')

<!-- Button trigger modal -->
<div class="d-flex justify-content-end me-5">
  <button type="submit" class="text-light fw-bold btn btn-success" data-bs-toggle="modal" data-bs-target="#createCourseModal"
    id="create_course">Create Course</button>
</div>


<!-- Modal -->
<div class="modal fade" id="createCourseModal" tabindex="-1" aria-labelledby="createCourseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" style="max-height: 90vh;">
    <div class="modal-content">

      <div class="modal-header">
        <h1 class="modal-title fs-5" id="createCourseModalLabel">Create Course</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
        <form action="{{ Route('create_course') }}" method="POST" enctype="multipart/form-data" id="CourseCreateForm">
          @csrf

          <div class="modal-body" style="overflow-y: auto; max-height: 60vh;">
            <div class="mb-3">
              <label for="title" class="col-form-label-lg fw-bold">Title</label>
              <div>
                <input type="text" class="form-control" id="title" placeholder="Give a title of this course"
                  name="title">
              </div>
              <h5 id="titlecheck" style="color: red; font-weight: bold;"></h5>
            </div>

            <div class="mb-3">
              <label for="description" class="col-form-label-lg fw-bold">Description</label>
              <div>
                <textarea class="form-control" placeholder="Add a short description to explain about the course"
                  name="description" id="description" style="height: 100px"></textarea>
              </div>
              <h5 id="descriptioncheck" style="color: red; font-weight: bold;"></h5>
            </div>

            <div class="mb-5">
              <label for="duration" class="col-form-label-lg fw-bold">Course Completion Time</label>
              <div>
                <input type="number" class="form-control" id="duration" name="duration"
                  placeholder="Add Course Duration">
              </div>
              
              <h5 id="durationcheck" style="color: red; font-weight: bold;"></h5>

              <div class="col-auto">
                <span id="passwordHelpInline" class="form-text fw-bold">
                  Add Course Duration in Minutes
                </span>
              </div>
            </div>

            <div class="form-check form-switch pl-5 mb-5">
              <div>
                <input class="form-check-input" type="checkbox" role="switch" id="check_badge" name="check_badge">
                <label class="form-check-label" for="check_badge">Has This Course any Badge?</label>
              </div>
            </div>

            <div>
              <label for="thumbnail" class="col-form-label-lg fw-bold">Upload Thumbnail:</label>
              <div>
                <input type="file" id="thumbnail" class="form-control" name="thumbnail" accept="image/jpeg, image/png">
              </div>
              <h5 id="thumbnailcheck" style="color: red; font-weight: bold;"></h5>
            </div>

          </div>
          <div class="modal-footer">
            <input type="submit" class="btn btn-success" name="submit" value="Submit">
          </div>
      
      </form>

    </div>
  </div>
</div>


@if (count($courses) > 0)
<div class="m-5 row" id="show_courses">
  @foreach ($courses as $c)
    <div class="col-md-4 mb-5">
        <div class="card course-card h-100 w-100 d-flex flex-column custom-transparent-card" data-course-id="{{ $c->id }}">
          <img src="{{ asset('storage/' . $c->thumbnail) }}" class="card-img-top" alt="..." style="height: 250px; border-radius:16px;">
          <div class="card-body flex-grow-1 d-flex flex-column">
            <h5 class="card-title fw-bold">{{ $c->title }}</h5>
            <p class="card-text">{{ $c->description }}</p>
          </div>
          <div class="card-footer text-body-secondary d-flex justify-content-between pb-0" style="background-color: transparent; border-top: none;">
            <p class="text-light">{{ $c->duration }} <span class="fs-6 text-light">Minutes</span></p>
            <p class="text-light fw-bold">{{ $c->course_type}}</p>
          </div>
          <div class="card-footer d-flex justify-content-between flex-nowrap gap-3" style="background-color: transparent; border-top: none;">
            <a href="{{ Route('CourseManage', ['cid' => $c->id]) }}" class="btn btn-outline-light d-flex align-items-center gap-2"> <i class="fas fa-cog"></i> Course Settings</a>            
            <a href="{{ Route('show_manage_chapter', ['cid' => $c->id]) }}" class="btn btn-outline-light d-flex align-items-center gap-2"> <i class="fas fa-layer-group"></i> Chapter Settings</a>            
            <a href="{{ route('final_quiz', ['cid' => $c->id]) }}" class="btn btn-outline-light d-flex align-items-center gap-2"> <i class="fas fa-question-circle"></i> Final Quiz </a>          
          </div>
        </div>
    </div>
  @endforeach
</div>

@else
  <div class="d-flex flex-column align-items-center mt-5">
    <img src="{{asset('storage/common_image/no_data.png')}}" alt="no data found" style="height: 80px; width: 80px;">
    <h1 class="text-white">Oops!!</h1>
    <h3 class="text-white">You did not create any course till now</h3>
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

@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
      $("#titlecheck").hide();
      $("#descriptioncheck").hide();
      $("#durationcheck").hide();
      $("#thumbnailcheck").hide();


      $("#CourseCreateForm").submit(function (event) {
          let isValid = true;
          let firstInvalidField = null;
          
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

          if (!validateThumbnail()) {
              firstInvalidField = $("#thumbnail");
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
              $("#thumbnailcheck").html("Please upload a thumbnail").show();
              return false;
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
