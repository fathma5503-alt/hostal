
@extends('layout.base')
@section('content')
    <div style="width: 50%; height: 50%;">
        @if(session('error'))
    <div class="alert alert-success">
        {{ session('error') }}
        @endif
    </div>
<section >
    <div  class="signup">
    <h4>Create User</h4>
<form class="form1" action="{{ url ('create_user') }}" method="post">
  @csrf
    <input name="name" type="text" placeholder="Enter Name">
    <input name="email" type="email" placeholder="Enter Email">
    <input name="dob" type="date" placeholder=>
    <div class="form-radio1">
 <input class="radio" type="radio" name="gender" id=""  value="male">
<label for="male">Male</label>
  <input class="radio" type="radio" name="gender" id="" value="female">
  <label for="male">Female</label>
  <input class="radio" type="radio" name="gender" id=""  value="other">
   <label for="male">Other</label>
    </div>
    <input name="password" type="password" placeholder="Password">
    <input name="re_password" type="password" placeholder="Re Password">
    <input name="phone" type="number" placeholder="Number">
<button>Sign Up</button>
</form>
</div>
</section>


@endsection