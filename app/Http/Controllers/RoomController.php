<?php
namespace App\Http\Controllers;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('room_no')->get();
        return view('rooms.index', compact('rooms'));
    }

   public function create() {
    return view('rooms.create');
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_no' => 'required|unique:rooms,room_no',
            'type' => 'nullable|string',
            'price' => 'nullable|numeric',
            'status' => 'in:available,occupied'
        ]);
        Room::create($data);
        return redirect()->route('rooms.index')->with('success','Room created.');
    }

    public function edit(Room $room) { return view('rooms.edit', compact('room')); }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'room_no' => 'required|unique:rooms,room_no,'.$room->id,
            'type' => 'nullable|string',
            'price' => 'nullable|numeric',
            'status' => 'in:available,occupied'
        ]);
        $room->update($data);
        return redirect()->route('rooms.index')->with('success','Room updated.');
    }

    public function destroy(Room $room)
    {
        // Prevent deleting occupied room; optional
        if ($room->status === 'occupied') {
            return back()->with('error','Cannot delete an occupied room.');
        }
        $room->delete();
        return redirect()->route('rooms.index')->with('success','Room deleted.');
    }
}
