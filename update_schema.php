<?php
// Bootstrap CodeIgniter
require 'system/Test/bootstrap.php';

$db = \Config\Database::connect();
$sql = "ALTER TABLE order_items MODIFY commission DECIMAL(10,2) NOT NULL DEFAULT 0.00";

if ($db->query($sql)) {
    echo "Schema updated successfully.\n";
} else {
    echo "Schema update failed.\n";
    print_r($db->error());
}
