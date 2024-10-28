<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activities_log';
    
    protected $fillable = [
        'user_id',
        'activity_type',
        'description',
        'ip_address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusColorAttribute()
    {
        return match($this->activity_type) {
            'create' => 'success',
            'update' => 'info',
            'delete' => 'danger',
            default => 'secondary'
        };
    }
}
