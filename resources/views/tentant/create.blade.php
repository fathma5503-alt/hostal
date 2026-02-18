@extends('layout.base')
@section('content')
<div style="width: 50%; height: 50%;">

    @if(session('error'))
        <div class="alert alert-success">
            {{ session('error') }}
        </div>
    @endif

    <section>
        <form class="form1" action="{{ route('create_tent') }}" method="post">
            @csrf
            <input type="text" name="name" placeholder="Name">
            <input name="phone" type="number" placeholder="Phone No">
            <input name="proof" type="text" placeholder="Proof">
            <input name="email" type="email" placeholder="Email">
            
  <select name="room_no" id="" placeholder="Room No">
   @foreach($room as $r)
    <option value="{{$r->id}}">{{$r->room_no}}</option>
   @endforeach
    </select>
            <select name="status" required>
                <option value="paid">Paid</option>
                <option value="unpaid">Unpaid</option>
            </select>

            <button>save</button>
        </form>
    </section>

</div>
@endsection
