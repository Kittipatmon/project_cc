<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CcRoleAssignment extends Model
{
    protected $table = 'cc_role_assignments';

    protected $fillable = [
        'target_type',
        'target_key',
        'target_label',
        'role_id',
        'assigned_by',
        'assigned_signature',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(CcRole::class, 'role_id');
    }
}
