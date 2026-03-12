@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Customer</h3>

<form action="{{ route('customers.update',$customer->id) }}" method="POST">

@csrf
@method('PUT')

<input type="text"
name="name"
value="{{ $customer->name }}"
class="form-control mb-2">

<input type="text"
name="phone"
value="{{ $customer->phone }}"
class="form-control mb-2">

<input type="email"
name="email"
value="{{ $customer->email }}"
class="form-control mb-2">

<textarea name="address"
class="form-control mb-2">

{{ $customer->address }}

</textarea>

<button class="btn btn-primary">
Update Customer
</button>

</form>

</div>

@endsection
