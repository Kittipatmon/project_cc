<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstockCategory extends Model
{
    protected $table = 'estock_categories';

    protected $fillable = [
        'name',
        'description',
        'is_returnable',
        'sort_order',
    ];

    protected $casts = [
        'is_returnable' => 'boolean',
        'sort_order' => 'integer',
    ];
}
