<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Showtime extends Model
{
    use HasFactory;

    protected $primaryKey = 'showtime_id';

    protected $fillable = [
        'movie_id',
        'theater_id',
        'show_date',
        'show_time',
        'available_seats',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'show_date' => 'date',
            'available_seats' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class, 'movie_id', 'movie_id');
    }

    public function theater(): BelongsTo
    {
        return $this->belongsTo(Theater::class, 'theater_id', 'theater_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'showtime_id', 'showtime_id');
    }
}
