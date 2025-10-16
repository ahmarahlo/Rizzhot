<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomType extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Satu Tipe Kamar bisa dimiliki banyak Kamar
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
