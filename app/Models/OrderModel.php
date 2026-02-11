<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
   protected $table = 'orders';
    protected $allowedFields = [
        'user_id', 
        'total_amount', 
        'status',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_pincode'
    ];

}
