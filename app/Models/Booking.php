<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// ... (namespace, use statements)
class Booking extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Sebuah Booking hanya dimiliki satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Sebuah Booking hanya untuk satu Kamar
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
