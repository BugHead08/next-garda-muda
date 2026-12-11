<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganisasiComment extends Model
{
    public $timestamps = false;

    protected $table = 'organisasi_comments';

    protected $fillable = [
        'post_id',
        'owner_token',
        'author_name',
        'comment_text',
        'created_at',
    ];
}