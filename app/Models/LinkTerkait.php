<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LinkTerkait extends Model
{
    protected $table = 'link_terkait';
    
    protected $fillable = [
        'nama',
        'url',
        'image',
        'deskripsi',
        'status'
    ];
}
