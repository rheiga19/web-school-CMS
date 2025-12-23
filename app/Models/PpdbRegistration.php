<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ppdb_wave_id',
        'no_pendaftaran',
        'nama_lengkap',
        'nisn',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'asal_sekolah',
        'pilihan_jurusan',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function wave()
    {
        return $this->belongsTo(PpdbWave::class, 'ppdb_wave_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function document()
    {
        return $this->hasOne(PpdbDocument::class);
    }

    /* Scope */
    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }
}
