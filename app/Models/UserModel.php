<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'role_id',
        'name',
        'email',
        'password',
        'phone',
        'status',
        'mobile',
        'otp',
        'is_mobile_verified',
        'bank_name',
        'account_number',
        'ifsc_code'
    ];

    protected $useSoftDeletes = true;

    protected $useTimestamps = true;
}
