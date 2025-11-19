<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        $rooms = [
            ['room_no'=>'101','type'=>'Single','price'=>20],
            ['room_no'=>'102','type'=>'Single','price'=>20],
            ['room_no'=>'201','type'=>'Double','price'=>35],
            ['room_no'=>'301','type'=>'Suite','price'=>80],
        ];
        foreach($rooms as $r) Room::create($r);
    }
}
