<?php
// Bootstrap CodeIgniter
require 'system/Test/bootstrap.php';

$db = \Config\Database::connect();
$fields = $db->getFieldData('order_items');

foreach ($fields as $field) {
    echo $field->name . ": " . $field->type . "\n";
}
