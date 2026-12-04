<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CcRbacLog extends Model
{
    protected $table = 'cc_rbac_logs';

    protected $fillable = [
        'action',
        'target_type',
        'target_label',
        'old_value',
        'new_value',
        'actor_name',
        'note',
    ];
}
