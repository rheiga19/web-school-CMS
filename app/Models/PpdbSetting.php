<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun_ajaran',
        'status',
    ];

    public function waves()
    {
        return $this->hasMany(PpdbWave::class);
    }

    /* Scope */
    public function scopeActive($query)
    {
        return $query->where('status', 'open');
    }
}
