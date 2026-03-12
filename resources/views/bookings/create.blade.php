@extends('layouts.app')

@section('content')

<div class="container">

<h3>Create Booking</h3>

<form action="{{ route('bookings.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Customer</label>

<select name="customer_id" class="form-control">

@foreach($customers as $customer)

<option value="{{ $customer->id }}">
{{ $customer->name }}
</option>

@endforeach

</select>

</div>


<div class="mb-3">

<label>Room</label>

<select name="room_id" class="form-control">

@foreach($rooms as $room)

<option value="{{ $room->id }}">
Room {{ $room->room_number }}
</option>

@endforeach

</select>

</div>


<div class="mb-3">

<label>Check In</label>

<input type="date" name="check_in" class="form-control">

</div>


<div class="mb-3">

<label>Check Out</label>

<input type="date" name="check_out" class="form-control">

</div>


<div class="mb-3">

<label>Total Price</label>

<input type="number" name="total_price" class="form-control">

</div>


<div class="mb-3">

<label>Status</label>

<select name="status" class="form-control">

<option>Pending</option>
<option>Confirmed</option>
<option>Cancelled</option>

</select>

</div>


<button class="btn btn-success">Save Booking</button>

</form>

</div>

@endsection
