<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbWave extends Model
{
    use HasFactory;

    protected $fillable = [
        'ppdb_setting_id',
        'nama_gelombang',
        'kuota',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function setting()
    {
        return $this->belongsTo(PpdbSetting::class, 'ppdb_setting_id');
    }

    public function registrations()
    {
        return $this->hasMany(PpdbRegistration::class);
    }

    /* Scope */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }
}
