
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
<form class="form1" action="signin" method="post">
    @csrf
    <input name="email" type="email" placeholder="Enter Email">
    <input name="password" type="password" placeholder="Password">
<button>Login</button>
</form>
</div>
</section>


@endsection
