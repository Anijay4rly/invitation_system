<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'event_id',
        'invitation_type', // single / double
        'status',
        'gender',        // pending / attended
        'qr_code',
    ];

    /**
     * Default attribute values
     */
    protected $attributes = [
        'status' => 'pending',
        'invitation_type' => 'single',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($guest) {
            if (!$guest->qr_code) {
                $guest->qr_code = Str::uuid(); // unique QR token
            }
        });
    }

    /**
     * Relation: Guest belongs to Event
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Check if invitation is double
     */
    public function isDouble()
    {
        return $this->invitation_type === 'double';
    }

    /**
     * Check if guest has attended
     */
    public function hasAttended()
    {
        return $this->status === 'attended';
    }
}
