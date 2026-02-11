<?php

namespace App\Controllers;

class Debug extends BaseController
{
    public function schema()
    {
        $db = \Config\Database::connect();
        $fields = $db->getFieldData('withdrawals');
        
        echo "<pre>";
        foreach ($fields as $field) {
            echo $field->name . ": " . $field->type . " (" . $field->max_length . ")\n";
        }
        echo "</pre>";
        
        echo "<hr>";
        echo "ENV Commission: " . env('app.commission_rate', 'NOT_SET');
    }

    public function updateSchema()
    {
        $db = \Config\Database::connect();
        
        // Add transaction_id to withdrawals
        $sql = "ALTER TABLE withdrawals 
                ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(50) NULL AFTER id";
        
        if ($db->query($sql)) {
            echo "<br>Schema updated: Added transaction_id to withdrawals table.";
        } else {
            echo "<br>Schema update failed (withdrawals).";
            print_r($db->error());
        }
    }
}
