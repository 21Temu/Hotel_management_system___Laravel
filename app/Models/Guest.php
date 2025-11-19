<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'room_id','client_name','gender','age','phone','email','id_card_path','check_in','check_out'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
