@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex justify-center items-center p-6">
  <div class="bg-white shadow-2xl rounded-2xl w-full max-w-2xl p-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">
      ✏️ Edit Room — {{ $room->room_no }}
    </h1>

    <form action="{{ route('rooms.update', $room->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-2 gap-4">

        <div>
          <label class="block text-sm font-medium text-gray-600">Room No</label>
          <input type="text" name="room_no" value="{{ old('room_no', $room->room_no) }}" required
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
          @error('room_no') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-600">Type</label>
          <input type="text" name="type" value="{{ old('type', $room->type) }}"
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-600">Price</label>
          <input type="number" name="price" value="{{ old('price', $room->price) }}"
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-600">Status</label>
          <select name="status" class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
            <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Available</option>
            <option value="occupied" {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>Occupied</option>
          </select>
        </div>

      </div>

      <div class="mt-6 flex justify-between">
        <a href="{{ route('rooms.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded">
          ← Back
        </a>
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded shadow">
          💾 Update Room
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
