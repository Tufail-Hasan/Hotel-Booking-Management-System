@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Booking</h3>

<form action="{{ route('bookings.update',$booking->id) }}" method="POST">

@csrf
@method('PUT')

<select name="customer_id" class="form-control mb-2">

@foreach($customers as $customer)

<option value="{{ $customer->id }}"
{{ $booking->customer_id==$customer->id?'selected':'' }}>

{{ $customer->name }}

</option>

@endforeach

</select>


<select name="room_id" class="form-control mb-2">

@foreach($rooms as $room)

<option value="{{ $room->id }}"
{{ $booking->room_id==$room->id?'selected':'' }}>

Room {{ $room->room_number }}

</option>

@endforeach

</select>


<input type="date"
name="check_in"
value="{{ $booking->check_in }}"
class="form-control mb-2">


<input type="date"
name="check_out"
value="{{ $booking->check_out }}"
class="form-control mb-2">


<input type="number"
name="total_price"
value="{{ $booking->total_price }}"
class="form-control mb-2">


<select name="status" class="form-control mb-2">

<option {{ $booking->status=='Pending'?'selected':'' }}>Pending</option>

<option {{ $booking->status=='Confirmed'?'selected':'' }}>Confirmed</option>

<option {{ $booking->status=='Cancelled'?'selected':'' }}>Cancelled</option>

</select>


<button class="btn btn-primary">
Update Booking
</button>

</form>

</div>

@endsection
