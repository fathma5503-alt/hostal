<?php

namespace App\Http\Controllers;
use App\Models\room;
use App\Models\lists;

use Illuminate\Http\Request;

class ListController extends Controller
{
     public function show_list(){
        $lists = lists::with(['room'])->latest()->get();
        return view('show_list',compact('lists'));
    }
}
