@extends('layout.base')
@section('content')

<form class="form1" action="{{ route('create_tent.update', $tentant->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input name="name" type="text" placeholder="Name" value="{{ old('name', $tentant->name) }}">

    <input name="phone" type="number" placeholder="Phone No" value="{{ old('phone', $tentant->phone) }}">

    <input name="proof" type="text" placeholder="Proof" value="{{ old('proof', $tentant->proof) }}">

    <input name="email" type="email" placeholder="Email" value="{{ old('email', $tentant->email) }}">

    <select name="room_no">
        @foreach($room as $r)
            <option value="{{ $r->id }}" @selected($tentant->room_no == $r->room_no)>
                {{ $r->room_no }}
            </option>
        @endforeach
    </select>
 
    <select name="status">
        <option value="paid" @selected($tentant->status=='paid')>Paid</option>
        <option value="unpaid" @selected($tentant->status=='unpaid')>Unpaid</option>
    </select>

    <button>Save</button>
</form>

@endsection
