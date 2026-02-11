<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateOrderStatusEnum extends Migration
{
    public function up()
{
    $this->forge->modifyColumn('orders', [
        'status' => [
            'type' => 'ENUM',
            'constraint' => ['pending', 'paid', 'shipped', 'delivered', 'cancelled'],
            'default' => 'pending'
        ]
    ]);
}

public function down()
{
    // optional rollback
}

}
