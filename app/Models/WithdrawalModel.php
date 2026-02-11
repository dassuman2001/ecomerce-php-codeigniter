<?php

namespace App\Models;

use CodeIgniter\Model;

class WithdrawalModel extends Model
{
    protected $table = 'withdrawals';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id','vendor_id','amount','status','transaction_id'];
    protected $useTimestamps = true;
}
