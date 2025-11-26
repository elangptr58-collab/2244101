<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingSeo extends Model
{
    protected $table = 'setting_seo';

    protected $fillable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'robots',
    ];
}
