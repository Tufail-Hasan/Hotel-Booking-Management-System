@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between mb-3">
<h3>Rooms</h3>
<a href="{{ route('rooms.create') }}" class="btn btn-primary">Add Room</a>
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
<th>Room Number</th>
<th>Type</th>
<th>Price</th>
<th>Capacity</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@foreach($rooms as $room)

<tr>
<td>{{ $room->id }}</td>
<td>{{ $room->room_number }}</td>
<td>{{ $room->type }}</td>
<td>{{ $room->price }}</td>
<td>{{ $room->capacity }}</td>
<td>{{ $room->status }}</td>

<td>

<a href="{{ route('rooms.edit',$room->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('rooms.destroy',$room->id) }}" method="POST" style="display:inline">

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
