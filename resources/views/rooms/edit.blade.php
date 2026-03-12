@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Room</h3>

<form action="{{ route('rooms.update',$room->id) }}" method="POST">

@csrf
@method('PUT')

<input type="text" name="room_number" value="{{ $room->room_number }}" class="form-control mb-2">

<input type="text" name="type" value="{{ $room->type }}" class="form-control mb-2">

<input type="number" name="price" value="{{ $room->price }}" class="form-control mb-2">

<input type="number" name="capacity" value="{{ $room->capacity }}" class="form-control mb-2">

<select name="status" class="form-control mb-2">

<option {{ $room->status=='Available'?'selected':'' }}>Available</option>
<option {{ $room->status=='Booked'?'selected':'' }}>Booked</option>

</select>

<button class="btn btn-primary">Update</button>

</form>

</div>

@endsection
