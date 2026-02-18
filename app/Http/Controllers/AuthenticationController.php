<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthenticationController extends Controller
{
    public function signup(){
        return view('Auth.signup');
    }
    public function create_user(Request $request){
        $password = $request -> password;
        $re_password = $request -> re_password;
if(strcmp($password,$re_password )==0){
$filename=null;

    if($request->hasFile("profile_pic")){
        $file =$request-> file("profile_pic");
        $filename = time() . '_' . $file->getClientorginalName();
    }
$user = User::create([

    'name' => $request ->name,
    'email'=> $request ->email,
    'password' => $request ->password,
    'gender' => $request ->gender,
    'dob' => $request ->dob,
    'phone' => $request ->phone,
    'profile_pic' =>$filename,

]);
    if($user && $request->hasFile("profile_pic")){
        $file->move(public_path("profile_pic/"),$filename);
    }
    return redirect()->route('login')->with('success');
}
else{
    return redirect()->back()->with('error','re enter password');
}
    }

    public function login(){
        return view('Auth.login');
    }
       public function signin(Request $request){
        $credinal = $request ->only('email','password');
        if(Auth::attempt($credinal)){
           return redirect('/');
            
        }
        else{
        return redirect()->back()->with('error', 'invalid email or password');
  }
   }
}
