<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\room;

class RoomController extends Controller
{
    public function create_room(){
        return view('Room.create');

    }
    public function create_ro(Request $request){
        $room = new room();
        $room -> room_no = $request ->room_no;
        $room -> capacity = $request ->capacity;
        $room -> rent = $request ->rent;
        $room->status = $request->status;
        $room -> save();
        return redirect()->route('show_room')->with('success','Room added successfully');
    }
      public function show_room(){
    $room = room::all();
    return view("Room.show_room", compact("room"));

   }
     public function destroy($id){
        $room = room::findOrFail($id);

        $room->delete();
        return redirect()->route('show_room')->with('working', 'Room Delete Successfully');
    }
       public function  update_room($id){
    $room = room::findOrFail($id);
    return view("Room.update_room", compact("room"));
   }
   public function update(Request $request, $id)
    {
        $data = $request->validate([
            'room_no' => 'required|string|max:255',
            'capacity' => 'required|string|max:20',
            'rent' => 'required|string',
            'status' => 'required|string',

        ]);

        $room = room::findOrFail($id);
        $room -> update($data);

        return redirect()->route('show_room')
         ->with('success', 'Room updated successfully.');
    }

}


