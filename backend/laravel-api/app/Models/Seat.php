<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Seat extends Model
{
    use HasFactory;

    protected $primaryKey = 'seat_id';

    protected $fillable = [
        'theater_id',
        'seat_number',
        'seat_status',
    ];

    public function theater(): BelongsTo
    {
        return $this->belongsTo(Theater::class, 'theater_id', 'theater_id');
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_seats', 'seat_id', 'booking_id')
            ->withPivot('showtime_id')
            ->withTimestamps();
    }
}
