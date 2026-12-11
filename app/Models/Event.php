<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'tanggal_event',
        'nama_event',
        'waktu_event',
        'lokasi_event',
    ];

    protected $casts = [
        'tanggal_event' => 'date',
    ];
}