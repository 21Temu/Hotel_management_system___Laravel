@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex justify-center items-center p-6">
  <div class="bg-white shadow-2xl rounded-2xl w-full max-w-3xl p-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 text-center">
      ✏️ Edit Guest — {{ $guest->client_name }}
    </h1>

    <form action="{{ route('guests.update', $guest->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="grid grid-cols-2 gap-6">
        
        {{-- Room --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Select Room</label>
          <select name="room_id" required class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
            @foreach ($rooms as $room)
              <option value="{{ $room->id }}" {{ $guest->room_id == $room->id ? 'selected' : '' }}>
                {{ $room->room_no }} — {{ ucfirst($room->type) }} ({{ ucfirst($room->status) }})
              </option>
            @endforeach
          </select>
          @error('room_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Client Name --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Client Name</label>
          <input type="text" name="client_name" value="{{ old('client_name', $guest->client_name) }}" required
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
          @error('client_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Gender --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Gender</label>
          <select name="gender" class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
            <option value="">-- Select --</option>
            <option value="Male" {{ old('gender', $guest->gender) == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $guest->gender) == 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ old('gender', $guest->gender) == 'Other' ? 'selected' : '' }}>Other</option>
          </select>
        </div>

        {{-- Age --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Age</label>
          <input type="number" name="age" value="{{ old('age', $guest->age) }}"
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        {{-- Phone --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Phone</label>
          <input type="text" name="phone" value="{{ old('phone', $guest->phone) }}"
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        {{-- Email --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" value="{{ old('email', $guest->email) }}"
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        {{-- ID Card Upload --}}
        <div class="col-span-2">
          <label class="block text-sm font-medium text-gray-700">ID Card (leave blank to keep current)</label>
          <input type="file" name="id_card"
                 class="w-full border rounded p-2 focus:outline-none focus:ring focus:ring-blue-300">
          @if ($guest->id_card_path)
            <p class="text-gray-500 text-sm mt-1">Current: {{ $guest->id_card_path }}</p>
          @endif
        </div>

      </div>

      {{-- Submit --}}
      <div class="mt-6 flex justify-between">
        <a href="{{ route('guests.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-2 rounded">
          ← Back
        </a>
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded shadow">
          💾 Update Guest
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
