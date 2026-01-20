@extends('layouts.app')

@section('content')

<div class="container">
	<h3 class="text-center mb-2">LEADER BOARD</h3>
	<hr class="border border-black border-2 opacity-150 d-none d-md-block mb-5" />

<table id="myTable" class="display table-hover mt-5">
	<thead class="text-center">
		<tr style="border: 2px solid white">
			<th class="text-center" style="border: 2px solid white">Profile Photo</th>
			<th class="text-center" style="border: 2px solid white">Name</th>
			<th class="text-center" style="border: 2px solid white">Rank</th>
			<th class="text-center" style="border: 2px solid white">Score</th>
		</tr>
	</thead>
	<tbody class="text-center">
		<?php $i = 1  ?>

		@foreach ($leader_board_data as $lb)

		<tr style="border: 2px solid white">
			<td class="text-center" style="border: 2px solid white"><img src="{{'storage/' .$lb->profile_photo}}" alt="" style="height: 50px; width=50px; border-radius: 200px"></td>
			<td class="text-center" style="border: 2px solid white">{{$lb->name}}</td>
			<td class="text-center" style="border: 2px solid white">{{$i}}</td>
			<td class="text-center" style="border: 2px solid white">{{$lb->score}}</td>
		</tr>

		<?php $i = $i + 1 ?>
		@endforeach
	</tbody>
</table>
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
    $(document).ready(function() {
        $('#myTable').DataTable();
	});
</script>
@endpush