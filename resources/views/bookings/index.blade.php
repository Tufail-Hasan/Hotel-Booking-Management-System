@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between mb-3">

<h3>Bookings</h3>

<a href="{{ route('bookings.create') }}" class="btn btn-primary">
New Booking
</a>

</div>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif


<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Customer</th>
<th>Room</th>
<th>Check In</th>
<th>Check Out</th>
<th>Total Price</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($bookings as $booking)

<tr>

<td>{{ $booking->id }}</td>

<td>{{ $booking->customer->name }}</td>

<td>{{ $booking->room->room_number }}</td>

<td>{{ $booking->check_in }}</td>

<td>{{ $booking->check_out }}</td>

<td>{{ $booking->total_price }}</td>

<td>{{ $booking->status }}</td>

<td>

<a href="{{ route('bookings.edit',$booking->id) }}"
class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('bookings.destroy',$booking->id) }}"
method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">Delete</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection
