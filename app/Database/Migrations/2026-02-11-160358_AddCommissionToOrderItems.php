<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCommissionToOrderItems extends Migration 
{
    public function up()
{
    $this->forge->addColumn('order_items', [
        'commission' => [
            'type' => 'DECIMAL',
            'constraint' => '10,2',
            'default' => 0
        ]
    ]);
}
public function down()
{
    $this->forge->dropColumn('order_items', 'commission');
}

}