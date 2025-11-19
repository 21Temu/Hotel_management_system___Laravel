<?php
namespace App\Http\Controllers;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::with('room')->orderBy('created_at','desc')->get();
        $rooms = Room::orderBy('room_no')->get();
        return view('guests.index', compact('guests','rooms'));
    }

    public function create()
    {
        $rooms = Room::where('status','available')->orderBy('room_no')->get();
        return view('guests.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'client_name' => 'required|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'age' => 'nullable|integer|min:0',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'id_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after_or_equal:check_in',
        ]);

        // Check room availability again (race condition safety)
        $room = Room::findOrFail($data['room_id']);
        if ($room->status === 'occupied') {
            return back()->with('error', 'Room is taken — please choose another room.')->withInput();
        }

        if ($request->hasFile('id_card')) {
            $path = $request->file('id_card')->store('id_cards','public');
            $data['id_card_path'] = $path;
        }

        $guest = Guest::create($data);

        // Mark room as occupied
        $room->update(['status' => 'occupied']);

        return redirect()->route('guests.index')->with('success','Guest added and room reserved.');
    }

    public function edit(Guest $guest)
    {
        $rooms = Room::orderBy('room_no')->get();
        return view('guests.edit', compact('guest','rooms'));
    }

    public function update(Request $request, Guest $guest)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'client_name' => 'required|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'age' => 'nullable|integer|min:0',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'id_card' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after_or_equal:check_in',
        ]);

        // If room changed: free old room and occupy new room if available
        if ($guest->room_id != $data['room_id']) {
            $newRoom = Room::findOrFail($data['room_id']);
            if ($newRoom->status === 'occupied') {
                return back()->with('error','New room is occupied — choose another.')->withInput();
            }
            // free old room
            $oldRoom = $guest->room;
            if ($oldRoom) $oldRoom->update(['status' => 'available']);
            // occupy new room
            $newRoom->update(['status' => 'occupied']);
        }

        if ($request->hasFile('id_card')) {
            // Delete old
            if ($guest->id_card_path) Storage::disk('public')->delete($guest->id_card_path);
            $path = $request->file('id_card')->store('id_cards','public');
            $data['id_card_path'] = $path;
        }

        $guest->update($data);

        return redirect()->route('guests.index')->with('success','Guest updated.');
    }

    public function destroy(Guest $guest)
    {
        // free up room when guest deleted (checkout)
        $room = $guest->room;
        if ($room) $room->update(['status' => 'available']);

        // remove id card file
        if ($guest->id_card_path) Storage::disk('public')->delete($guest->id_card_path);

        $guest->delete();

        return redirect()->route('guests.index')->with('success','Guest removed and room freed.');
    }

    public function show(Guest $guest)
    {
        return view('guests.show', compact('guest'));
    }
}
