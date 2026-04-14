<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name','event_id', 'phone', 'account_type', 'person_role'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
