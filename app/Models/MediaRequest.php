<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaRequest extends Model
{
    protected $table = 'media_requests';

    protected $fillable = [
        'request_code',
        'media_type',
        'media_subtype',
        'title',
        'purpose',
        'urgency',
        'channels',
        'dimensions',
        'headline',
        'sub_headline',
        'detail',
        'note',
        'reference_files',
        'duplicated_from_code',
        'requester_id',
        'requester_name',
        'requester_nickname',
        'department_name',
        'head_approver_name',
        'assigned_staff_name',
        'sla_days',
        'revision_count',
        'extra_days',
        'deadline_date',
        'requested_at',
        'completed_at',
        'requester_confirmed_at',
        'satisfaction_rating',
        'satisfaction_comment',
        'last_activity_at',
        'is_retroactive',
        'actual_used_date',
        'retroactive_reason',
        'completeness_status',
        'info_request_count',
        'status',
        'approval_step',
        'requester_signature',
        'head_signer_name',
        'head_signature',
        'head_signed_at',
        'head_note',
        'manager_cc_signer_name',
        'manager_cc_signature',
        'manager_cc_signed_at',
        'manager_cc_note',
    ];

    protected $casts = [
        'channels' => 'array',
        'reference_files' => 'array',
        'is_retroactive' => 'boolean',
        'deadline_date' => 'date',
        'actual_used_date' => 'date',
        'requested_at' => 'datetime',
        'completed_at' => 'datetime',
        'requester_confirmed_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'head_signed_at' => 'datetime',
        'manager_cc_signed_at' => 'datetime',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(MediaRequestComment::class, 'media_request_id')->orderBy('created_at', 'asc');
    }
}
