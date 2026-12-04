<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaService extends Model
{
    protected $table = 'cc_media_services';

    protected $fillable = [
        'media_type',
        'category_label',
        'subtype',
        'description',
        'icon',
        'sla_days',
        'revision_days',
        'revision_note',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sla_days' => 'integer',
        'revision_days' => 'integer',
        'sort_order' => 'integer',
    ];
}
