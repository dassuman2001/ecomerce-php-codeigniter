<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddShippingAddressToOrders extends Migration
{
    public function up()
    {
        $fields = [
            'shipping_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'shipping_phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'shipping_address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'shipping_city' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'shipping_state' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'shipping_pincode' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'null' => true,
            ],
        ];
        
        $this->forge->addColumn('orders', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('orders', [
            'shipping_name',
            'shipping_phone',
            'shipping_address',
            'shipping_city',
            'shipping_state',
            'shipping_pincode'
        ]);
    }
}
