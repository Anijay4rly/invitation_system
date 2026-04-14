<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'title',
        'occasion',
        'event_date',
        'description',
        'location',
        'cover_image',
        'event_owner',
    ];

    // Cast event_date to Carbon instance automatically
    protected $casts = [
        'event_date' => 'date',
    ];

    /**
     * Relation: Event has many Guests
     */
    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
