@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Payment</h3>

<form action="{{ route('payments.update',$payment->id) }}" method="POST">

@csrf
@method('PUT')

<select name="booking_id"
class="form-control mb-2">

@foreach($bookings as $booking)

<option value="{{ $booking->id }}"
{{ $payment->booking_id==$booking->id?'selected':'' }}>

Booking #{{ $booking->id }}

</option>

@endforeach

</select>


<input type="number"
name="amount"
value="{{ $payment->amount }}"
class="form-control mb-2">


<select name="payment_method"
class="form-control mb-2">

<option {{ $payment->payment_method=='Cash'?'selected':'' }}>
Cash
</option>

<option {{ $payment->payment_method=='Card'?'selected':'' }}>
Card
</option>

<option {{ $payment->payment_method=='Online'?'selected':'' }}>
Online
</option>

</select>


<select name="status"
class="form-control mb-2">

<option {{ $payment->status=='Pending'?'selected':'' }}>
Pending
</option>

<option {{ $payment->status=='Paid'?'selected':'' }}>
Paid
</option>

<option {{ $payment->status=='Failed'?'selected':'' }}>
Failed
</option>

</select>


<button class="btn btn-primary">
Update Payment
</button>

</form>

</div>

@endsection
