<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theater extends Model
{
    use HasFactory;

    protected $primaryKey = 'theater_id';

    protected $fillable = [
        'theater_name',
        'location',
        'capacity',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class, 'theater_id', 'theater_id');
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class, 'theater_id', 'theater_id');
    }
}
