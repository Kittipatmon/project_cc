<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaRequestComment extends Model
{
    protected $table = 'media_request_comments';

    protected $fillable = [
        'media_request_id',
        'author_name',
        'author_role',
        'comment_type',
        'message',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
    ];

    public function mediaRequest(): BelongsTo
    {
        return $this->belongsTo(MediaRequest::class, 'media_request_id');
    }
}
