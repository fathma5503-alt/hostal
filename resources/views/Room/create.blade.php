@extends('layout.base')
@section('content')
<div style="width: 50%; height: 50%;">

    @if(session('error'))
        <div class="alert alert-success">
            {{ session('error') }}
        </div>
    @endif
</div>
    <section>
        <form class="form1" action="{{ route('create_ro') }}" method="post">
            @csrf

            <input name="room_no" type="number" placeholder="Room No">
            <input name="capacity" type="text" placeholder="Capacity">
            <input name="rent" type="text" placeholder="Rent">

            <select name="status" required>
                <option value="available">Available</option>
                <option value="occupied">Occupied</option>
            </select>

            <button>save</button>
        </form>
    </section>

</div>
@endsection
