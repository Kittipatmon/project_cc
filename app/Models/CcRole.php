<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CcRole extends Model
{
    protected $table = 'cc_roles';

    protected $fillable = [
        'slug',
        'name',
        'description',
        'permissions',
        'is_system',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_system' => 'boolean',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(CcRoleAssignment::class, 'role_id');
    }
}
