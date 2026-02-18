<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tentant;
use App\Models\room;


class TentantController extends Controller
{
    public function create_tentant(){
        $room = room::all();

        return view('tentant.create',compact('room'));

    }
    public function create_tent(Request $request){
        $tentant = new tentant();
        $tentant -> name = $request ->name;
        $tentant -> phone = $request ->phone;
        $tentant -> proof = $request ->proof;
        $tentant -> email = $request ->email;
        $tentant -> room_no = $request ->room_no;
        $tentant->status = $request->status;
        $tentant -> save();
        return redirect()->route('show_tentant')->with('success','Tentant added successfully');
    }
   public function show_tentant(){
        $tentant = tentant::with(['room'])->latest()->get();
        return view('tentant.show_tentant',compact('tentant'));
    }
     public function destroy($id){
        $tentant = tentant::findOrFail($id);
        $tentant->delete();
       return redirect()->route('show_tentant')->with('working', 'Tentant Delete Successfully');

    }
       public function  update_tentant($id){
    $tentant = tentant::findOrFail($id);
    $room = room::all();
    return view("tentant.update_tentant", compact('tentant','room'));
   }
   public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'proof' => 'required|string',
            'email' => 'nullable|email',
            'room_no' => 'required|exists:rooms,room_no',
            'status' => 'required|string',

        ]);

        $tentant = tentant::findOrFail($id);
        $tentant -> update([
        'name'    => $request->name,
         'phone'    => $request->phone,
         'proof'    => $request->proof,
         'email'    => $request->email,
         'room_no' => $request->room_no,
         'status' => $request->status,
        ]);

        return redirect()->route('show_tentant')
         ->with('success', 'Tentant updated successfully.');
    }

}


