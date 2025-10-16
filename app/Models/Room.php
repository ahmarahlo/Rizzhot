<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// ... (namespace, use statements)
class Room extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Sebuah Kamar hanya memiliki satu Tipe Kamar
    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    // Sebuah Kamar bisa memiliki banyak Fasilitas
    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'facility_room');
    }

    // Sebuah Kamar bisa memiliki banyak Booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
