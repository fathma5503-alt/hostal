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
<a class="btn add" href="http://localhost/hostal/create_tentant">Add Tentants</a>
<table>
    <tr>
        <th>id</th>
        <th>Name</th>
        <th>Phone No</th>
        <th>Proof</th>
        <th>Email</th>
        <th>Room No</th>
        <th>Rent</th>
        <th>Status</th>
        <th>action</th>
    </tr>
    @foreach($tentant as $t)
    <tr>
          
        <td>
            {{$t->id}}
        </td>  
        <td>
            {{$t->name}}

        </td> 
        <td>
            {{$t->phone}}
        </td>  
         <td>
            {{$t->proof}}
        </td> 
         <td>
            {{$t->email}}
        </td> 
         <td>
            {{$t->room_no}}
        </td>  
          <td>
            {{$t->room->rent}}
        </td> 
          <td>
            {{$t->status}}
        </td>  
        <td>
            <a href="{{url('update_tentant/'.$t->id)}}" class="btn btn-success" id="update">update</a>
           <form action="{{ route('delete_tentant', $t->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button id="delete" type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this tentant?')">Delete</button>
            </form>    
        </td> 
    </tr>
    @endforeach
</table>
</section>
@endsection