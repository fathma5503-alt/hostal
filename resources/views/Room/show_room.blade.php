@extends('layout.base')
@section('content')
<section class="table">
    <div style="width: 50%; height: 50%;">
        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    </div>
    <div style="width: 50%; height: 50%;">
        @if(session('working'))
    <div class="alert alert-danger">
        {{ session('working') }}
    </div>
@endif
    </div>
<a class="btn add" href="http://localhost/hostal/create_room">Add Room</a>
<table>
    <tr>
        <th>id</th>
        <th>Room No</th>
        <th>Capacity</th>
        <th>Rent</th>
        <th>Status</th>
        <th>action</th>
    </tr>
    @foreach($room as $r)
    <tr>
          
        <td>
            {{$r->id}}
        </td>  
        <td>
            {{$r->room_no}}

        </td> 
        <td>
            {{$r->capacity}}
        </td>  
         <td>
            {{$r->rent}}
        </td>  
          <td>
            {{$r->status}}
        </td>  
        <td>
            <a href="{{url('update_room/'.$r->id)}}" class="btn btn-success" id="update">update</a>
           <form action="{{ route('delete_room', $r->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button id="delete" type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this room?')">Delete</button>
            </form>    
        </td> 
    </tr>
    @endforeach
</table>
</section>
@endsection