
@extends('layout.base')
@section('content')
    <div style="width: 50%; height: 50%;">
        @if(session('error'))
    <div class="alert alert-success">
        {{ session('error') }}
        @endif
    </div>

<section >
  
<form class="form1" action="{{ route ('create_ro.update',$room->id) }}" method="post">
    @csrf
    @method('PUT')
    <input name="room_no" type="number" placeholder="Room No" value="{{ old('number', $room->room_no) }}">
    <input name="capacity" type="text" placeholder="Capacity" value="{{ old('capacity', $room->capacity) }}">
    <input name="rent" type="text" placeholder="Rent" value="{{ old('rent', $room->rent) }}">
      <select name="status" required value="{{ old('status', $room->status) }}">
                <option value="available">Available</option>
                <option value="occupied">Occupied</option>
            </select>
<button>save</button>
</form>
</div>
</section>


@endsection
