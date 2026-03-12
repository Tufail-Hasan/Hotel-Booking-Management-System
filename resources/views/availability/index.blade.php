@extends('layouts.app')

@section('content')

<div class="container">

<h3 class="mb-4">Room Availability</h3>

<form action="{{ route('availability.check') }}" method="POST">

@csrf

<div class="row">

<div class="col-md-4">

<label>Check In</label>

<input type="date"
name="check_in"
class="form-control"
required>

</div>

<div class="col-md-4">

<label>Check Out</label>

<input type="date"
name="check_out"
class="form-control"
required>

</div>

<div class="col-md-4 mt-4">

<button class="btn btn-primary">
Check Availability
</button>

</div>

</div>

</form>


@if(isset($rooms))

<h4 class="mt-4">Available Rooms</h4>

<table class="table table-bordered mt-3">

<thead>

<tr>

<th>ID</th>
<th>Room Number</th>
<th>Type</th>
<th>Price</th>
<th>Capacity</th>
<th>Status</th>

</tr>

</thead>

<tbody>

@forelse($rooms as $room)

<tr>

<td>{{ $room->id }}</td>

<td>{{ $room->room_number }}</td>

<td>{{ $room->type }}</td>

<td>{{ $room->price }}</td>

<td>{{ $room->capacity }}</td>

<td>

<span class="badge bg-success">
Available
</span>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">
No Rooms Available
</td>

</tr>

@endforelse

</tbody>

</table>

@endif

</div>

@endsection
