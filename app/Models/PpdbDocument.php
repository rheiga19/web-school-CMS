<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'ppdb_registration_id',
        'ijazah',
        'kk',
        'akta',
        'foto',
    ];

    public function registration()
    {
        return $this->belongsTo(PpdbRegistration::class, 'ppdb_registration_id');
    }
}
