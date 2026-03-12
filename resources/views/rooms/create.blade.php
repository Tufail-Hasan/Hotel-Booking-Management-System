@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Room</h3>

<form action="{{ route('rooms.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Room Number</label>
<input type="text" name="room_number" class="form-control">
</div>

<div class="mb-3">
<label>Room Type</label>
<input type="text" name="type" class="form-control">
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price" class="form-control">
</div>

<div class="mb-3">
<label>Capacity</label>
<input type="number" name="capacity" class="form-control">
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option>Available</option>
<option>Booked</option>

</select>

</div>

<button class="btn btn-success">Save</button>

</form>

</div>

@endsection
