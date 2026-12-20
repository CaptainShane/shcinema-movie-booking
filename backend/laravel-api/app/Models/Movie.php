<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'movies';
    protected $primaryKey = 'movie_id';

    /**
     * Updated fillable attributes including 'image' for file upload.
     */
    protected $fillable = [
        'title',
        'genre',
        'duration',
        'release_date',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'release_date' => 'date',
        ];
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class, 'movie_id', 'movie_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'movie_id', 'movie_id');
    }
}
