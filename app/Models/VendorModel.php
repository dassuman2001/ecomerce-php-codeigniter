<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model
{
    protected $table = 'vendors';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'store_name',
        'business_email',
        'phone',
        'address',
        'status'
    ];

    protected $useTimestamps = true;
}
