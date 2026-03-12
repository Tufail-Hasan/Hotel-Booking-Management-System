@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between mb-3">

<h3>Payments</h3>

<a href="{{ route('payments.create') }}" class="btn btn-primary">
Add Payment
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
<th>Booking ID</th>
<th>Amount</th>
<th>Payment Method</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($payments as $payment)

<tr>

<td>{{ $payment->id }}</td>

<td>#{{ $payment->booking->id }}</td>

<td>{{ $payment->amount }}</td>

<td>{{ $payment->payment_method }}</td>

<td>{{ $payment->status }}</td>

<td>

<a href="{{ route('payments.edit',$payment->id) }}"
class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('payments.destroy',$payment->id) }}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection
