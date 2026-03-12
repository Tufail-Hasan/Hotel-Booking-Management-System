@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Payment</h3>

<form action="{{ route('payments.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Booking</label>

<select name="booking_id" class="form-control">

@foreach($bookings as $booking)

<option value="{{ $booking->id }}">
Booking #{{ $booking->id }}
</option>

@endforeach

</select>

</div>


<div class="mb-3">

<label>Amount</label>

<input type="number"
name="amount"
class="form-control">

</div>


<div class="mb-3">

<label>Payment Method</label>

<select name="payment_method"
class="form-control">

<option>Cash</option>
<option>Card</option>
<option>Online</option>

</select>

</div>


<div class="mb-3">

<label>Status</label>

<select name="status"
class="form-control">

<option>Pending</option>
<option>Paid</option>
<option>Failed</option>

</select>

</div>


<button class="btn btn-success">
Save Payment
</button>

</form>

</div>

@endsection
