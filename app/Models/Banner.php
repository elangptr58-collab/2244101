<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'description', 'image_url', 'link_url', 'position',
        'order_index', 'category', 'language', 'target_audience', 'click_count',
        'view_count', 'is_active', 'start_date', 'end_date', 'created_by', 'updated_by',
    ];
}

