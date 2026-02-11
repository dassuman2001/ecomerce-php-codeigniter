<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMobileAndOtpToUsers extends Migration
{
    public function up()
{
    $this->forge->addColumn('users', [
        'mobile' => [
            'type' => 'VARCHAR',
            'constraint' => 15,
            'null' => true,
        ],
        'otp' => [
            'type' => 'VARCHAR',
            'constraint' => 6,
            'null' => true,
        ],
        'is_mobile_verified' => [
            'type' => 'BOOLEAN',
            'default' => 0,
        ],
    ]);
}

    public function down()
    {
        // Revert added columns
        $this->forge->dropColumn('users', 'mobile');
        $this->forge->dropColumn('users', 'otp');
        $this->forge->dropColumn('users', 'is_mobile_verified');
    }

}
