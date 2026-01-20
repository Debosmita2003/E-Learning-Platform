@extends('layouts.app')

@push('style')
<link rel="stylesheet" href="{{ asset('css/dashboard_card.css') }}">
@endpush

@section('content')
    
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Enrolled Courses and Total Courses Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                {{Auth::user()->join_as == 'learner' ? 'Enrolled Courses' : 'Total Courses'}}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{Auth::user()->join_as == 'creator' ? $total_courses : $enrolled_courses}}</div>
                        </div>
                        <div class="col-auto">
                            @if(Auth::user()->join_as == 'learner')
                                <i class="fas fa-id-card fa-2x text-primary"></i>
                            @else
                                <i class="fas fa-shield-alt fa-2x text-primary"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Running Courses and Total Enrolled Students Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                {{Auth::user()->join_as == 'learner' ? 'Running Courses' : 'Total Enrolled Students'}}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{Auth::user()->join_as == 'creator' ? $enrolled_students : $runing_courses}}</div>
                        </div>
                        <div class="col-auto">
                            @if(Auth::user()->join_as == 'learner')
                                <i class="fas fa-play-circle fa-2x text-success"></i>
                            @else
                                <i class="fas fa-users fa-2x text-success"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Total Badges and Total Certify Students Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                {{Auth::user()->join_as == 'learner' ? 'Total Badges' : 'Total Certify Students'}}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{Auth::user()->join_as == 'creator' ? $total_certify_students : $total_badges}}</div>
                        </div>
                        <div class="col-auto">
                            @if(Auth::user()->join_as == 'learner')
                                <i class="fas fa-award fa-2x text-info"></i>
                            @else
                                <i class="fas fa-file-signature fa-2x text-info"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Total Certificates and Total earnings Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                {{Auth::user()->join_as == 'learner' ? 'Total Certificates' : 'Total Earnings'}}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{Auth::user()->join_as == 'creator' ? $total_earnings : $total_certificates}}</div>
                        </div>
                        <div class="col-auto">
                            @if(Auth::user()->join_as == 'learner')
                                <i class="fas fa-file-alt fa-2x text-warning"></i>
                            @else
                                <i class="fas fa-wallet fa-2x text-warning"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-sm-flex align-items-center justify-content-between mt-5">
            <h1 class="h3 mb-0">
                {{Auth::user()->join_as == 'learner' ? 'My Learning' : 'Course Summary'}}
            </h1>
        </div>

        @if (Auth::user()->join_as === 'learner')

            @if(count($my_learning) > 0)
                <div class="row row-cols-1 row-cols-md-3 mt-5 ms-2 ps-5">
                    @foreach ($my_learning as $ml)
                    <div class="col mb-5">
                        <a href="{{route('show_courses', ['cid' => $ml->id])}}" class="text-decoration-none">
                        <div class="card my_learning_card w-100 h-100">
                            <img src="{{asset('storage/' . $ml->thumbnail)}}" class="card-img-top" alt="thumbnail" style="width: 432px; height: 250px">
                            <div class="card-body">
                                <h5 class="card-title">{{$ml->title}}</h5>
                                <p class="card-text">{{$ml->description}}</p>
                            </div>
                            <div class="progress m-2" role="progressbar" aria-label="Example with label" aria-valuenow="{{$ml->progress}}%" aria-valuemin="0" aria-valuemax="100" style="height: 12px;">
                                <div class="progress-bar" style="width: {{$ml->progress}}%">{{round($ml->progress)}}%</div>
                            </div>
                        </div>
                        </a>
                    </div>
                    @endforeach
                </div>

            @else
                <div class="d-flex flex-column align-items-center mt-5">
                    <img src="{{asset('storage/common_image/no_data.png')}}" alt="no data found" style="height: 80px; width: 80px;">
                    <h1 class="text-white">Oops!!</h1>
                    <h3 class="text-white">You did not start to learn any course yet</h3>
                    <a href="{{route('course_list')}}" class="h5 text-decoration-underline">Start now</a>
                </div>

            @endif
            
        @elseif (Auth::user()->join_as == 'creator')

            <table id="myTable" class="table-striped display mt-5">
                <thead class="text-center">
                    <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Course Name</th>
                        <th class="text-center">Course Type</th>
                        <th class="text-center">Total Enrolled Students</th>
                        <th class="text-center">Total Certify Students</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php $i = 1; $j = 0  ?>
                    @foreach ($courses_summary as $cs)

                    <tr>
                        <td class="text-center">{{$i}}</td>
                        <td class="text-center">{{$cs->title}}</td>
                        <td class="text-center">{{$cs->course_type}}</td>
                        <td class="text-center">{{$cs->learner_count}}</td>
                        <td class="text-center">{{$certify_students[$j]->certified_count}}</td>
                    </tr>

                    <?php $i = $i + 1; $j = $j + 1 ?>
                    @endforeach
                </tbody>
            </table>

        @endif


    </div>
    <!-- end of content Row -->

    {{-- <div class="d-sm-flex align-items-center justify-content-between mt-5">
        <h1 class="h3 mb-0">
            @if (Auth::user()->join_as == 'learner')
                Skill Matrix
            @endif
        </h1>
    </div>

    @if (Auth::user()->join_as == 'learner')
        <div class="bg-white p-5 mt-5 card">
            <canvas id="chart" width="600" height="180"></canvas>
        </div>
    @endif --}}

</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->

<!-- Footer -->
<footer class="sticky-footer mt-5">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>Copyright &copy; Your Website 2025</span>
        </div>
    </div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>
@endsection

@push('script')
<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
        
    const labels = ['Category A', 'Category B', 'Category C']; // Y-axis labels
    const data = [12, 19, 3]; // X-axis values
    
    const ctx = document.getElementById('chart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)'
                ],
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y', // Makes the bars horizontal
            responsive: true,
            plugins: {
                legend: {
                    display: false // ✅ This removes the legend (label)
                }
            },
            scales: {
                y: {
                    grid: {
                        display: false // Removes horizontal grid lines
                    }
                }
            }
        }
    });

    });

</script>

@endpush