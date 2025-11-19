<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['room_no','type','price','status','notes'];

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function currentGuest()
    {
        return $this->hasOne(Guest::class)->latestOfMany();
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }
}
