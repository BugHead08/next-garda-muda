<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganisasiLike extends Model
{
    public $timestamps = false;

    protected $table = 'organisasi_likes';

    protected $fillable = [
        'post_id',
        'visitor_key',
        'created_at',
    ];
}