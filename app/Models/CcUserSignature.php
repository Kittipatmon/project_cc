<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CcUserSignature extends Model
{
    protected $table = 'cc_user_signatures';

    protected $fillable = [
        'emp_code',
        'employee_name',
        'signature_type',
        'signature_data',
    ];
}
