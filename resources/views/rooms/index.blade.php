@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-2xl font-semibold">Rooms</h1>
 <a href="{{ route('rooms.create') }}" 
   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">
   ➕ Add Room
</a>
</div>

<div class="bg-white p-4 rounded shadow">
  <table class="min-w-full">
    <thead><tr class="text-left"><th class="p-2">Room No</th><th class="p-2">Type</th><th class="p-2">Price</th><th class="p-2">Status</th><th class="p-2">Actions</th></tr></thead>
    <tbody>
      @foreach($rooms as $r)
      <tr class="border-t">
        <td class="p-2">{{ $r->room_no }}</td>
        <td class="p-2">{{ $r->type }}</td>
        <td class="p-2">{{ $r->price }}</td>
        <td class="p-2">
          <span class="px-2 py-1 rounded {{ $r->status=='available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
            {{ ucfirst($r->status) }}
          </span>
        </td>
        <td class="p-2">
          <a href="{{ route('rooms.edit',$r) }}" class="mr-2">Edit</a>
          <form action="{{ route('rooms.destroy',$r) }}" method="POST" class="inline" onsubmit="return confirm('Delete room?')">
            @csrf @method('DELETE')
            <button class="text-red-600">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
