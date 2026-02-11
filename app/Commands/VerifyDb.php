<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class VerifyDb extends BaseCommand
{
    protected $group       = 'Testing';
    protected $name        = 'verify:db';
    protected $description = 'Verifies database connectivity and table counts.';

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        CLI::write('Checking Database Connectivity...', 'yellow');

        try {
            $db->initialize();
            CLI::write('Database Connected!', 'green');
        } catch (\Throwable $e) {
            CLI::error('Database Connection Failed: ' . $e->getMessage());
            return;
        }

        $tables = ['users', 'products', 'orders', 'categories', 'vendors'];

        foreach ($tables as $table) {
            if ($db->tableExists($table)) {
                $count = $db->table($table)->countAllResults();
                CLI::write(sprintf("Table '%s' exists with %d rows.", $table, $count), 'green');
            } else {
                CLI::error(sprintf("Table '%s' DOES NOT EXIST.", $table));
            }
        }
        
        // Specific Check: Users should have at least one admin if seeded
        $admin = $db->table('users')->where('role', 1)->get()->getRow();
        if ($admin) {
             CLI::write("Admin User Found: " . $admin->email, 'green');
        } else {
             CLI::write("No Admin User Found via Role 1.", 'yellow');
        }
    }
}
