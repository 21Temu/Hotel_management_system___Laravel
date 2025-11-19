@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded mt-10">
    <h2 class="text-2xl font-semibold mb-6">Add New Room</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('rooms.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Room Number -->
            <div>
                <label class="block text-sm font-medium mb-1">Room Number</label>
                <input type="text" name="room_no" value="{{ old('room_no') }}"
                    class="w-full border p-2 rounded" placeholder="e.g. 101" required>
                @error('room_no')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Room Type -->
            <div>
                <label class="block text-sm font-medium mb-1">Room Type</label>
                <input type="text" name="type" value="{{ old('type') }}"
                    class="w-full border p-2 rounded" placeholder="Single, Double, Suite" required>
                @error('type')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Room Price -->
            <div>
                <label class="block text-sm font-medium mb-1">Price</label>
                <input type="number" name="price" value="{{ old('price') }}"
                    class="w-full border p-2 rounded" placeholder="e.g. 250" required>
                @error('price')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Room Status -->
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border p-2 rounded">
                    <option value="available" {{ old('status')=='available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ old('status')=='occupied' ? 'selected' : '' }}>Occupied</option>
                </select>
                @error('status')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                Add Room
            </button>
            <a href="{{ route('rooms.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection