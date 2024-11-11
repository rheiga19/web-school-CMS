<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    protected $table = 'events';
    
    protected $fillable = [
        'name',
        'description',
        'event_date',
        'location',
        'image',
        'status'
    ];

    protected $casts =[
        'event_date' => 'datetime'
    ];

    protected $dates = ['event_date', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
