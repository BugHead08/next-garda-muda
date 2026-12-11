<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    protected $table = 'sponsor';

    protected $fillable = [
        'nama_sponsor',
        'penanggung_jawab',
        'bentuk_dukungan',
        'no_whatsapp',
        'alamat',
    ];
}