@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-2xl font-semibold">Clients</h1>
  <a href="{{ route('guests.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Add Client</a>
</div>

<div class="bg-white shadow rounded overflow-hidden">
  <table class="min-w-full divide-y">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-3 text-left">Room</th>
        <th class="px-4 py-3 text-left">Name</th>
        <th class="px-4 py-3 text-left">Gender</th>
        <th class="px-4 py-3 text-left">Age</th>
        <th class="px-4 py-3 text-left">Check-in</th>
        <th class="px-4 py-3 text-left">ID Card</th>
        <th class="px-4 py-3 text-left">Actions</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y">
      @forelse($guests as $g)
      <tr>
        <td class="px-4 py-3">{{ $g->room->room_no ?? '-' }}</td>
        <td class="px-4 py-3 font-medium">{{ $g->client_name }}</td>
        <td class="px-4 py-3">{{ $g->gender }}</td>
        <td class="px-4 py-3">{{ $g->age }}</td>
        <td class="px-4 py-3">{{ optional($g->check_in)->format('Y-m-d') ?? '-' }}</td>
        <td class="px-4 py-3">
          @if($g->id_card_path)
            <a href="{{ asset('storage/' . $g->id_card_path) }}" target="_blank">View ID Card</a>
          @else
            -
          @endif
        </td>
        <td class="px-4 py-3">
          <a href="{{ route('guests.edit', $g) }}" class="px-2">Edit</a>
          <form action="{{ route('guests.destroy', $g) }}" method="POST" class="inline" onsubmit="return confirm('Delete guest & free room?')">
            @csrf
            @method('DELETE')
            <button class="px-2 text-red-600">Delete</button>
          </form>
        </td>
      </tr>
      @empty
        <tr><td colspan="7" class="p-4 text-center">No clients yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
