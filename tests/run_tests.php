<?php

// Standalone Test Runner for Backend Logic
// Bypasses Spark/PHPUnit CLI issues by using Curl and Direct DB checks.

$baseUrl = 'http://localhost:8080';
$dbConfig = [
    'host' => 'localhost',
    'user' => 'root',
    'pass' => '',
    'name' => 'ecommerce_db',
    'port' => 3307
];

function test_step($name, $callback) {
    echo "TEST: $name ... ";
    try {
        $result = $callback();
        if ($result === true) {
            echo "[PASS]\n";
        } else {
            echo "[FAIL] $result\n";
        }
    } catch (Exception $e) {
        echo "[ERROR] " . $e->getMessage() . "\n";
    }
}

function curl_get($path) {
    global $baseUrl;
    $ch = curl_init($baseUrl . $path);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $httpCode, 'body' => $response];
}

// 1. Database Connection Test
test_step("Database Connectivity", function() use ($dbConfig) {
    $conn = new mysqli($dbConfig['host'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name'], $dbConfig['port']);
    if ($conn->connect_error) return "Connection failed: " . $conn->connect_error;
    $conn->close();
    return true;
});

// 2. Public Pages
test_step("Home Page Load (TC001)", function() {
    $res = curl_get('/');
    if ($res['code'] !== 200) return "HTTP Code " . $res['code'];
    if (strpos($res['body'], 'Welcome to Our Marketplace') === false) return "Content mismatch";
    return true;
});

test_step("Login Page Load (TC002)", function() {
    $res = curl_get('/login');
    if ($res['code'] !== 200) return "HTTP Code " . $res['code'];
    if (strpos($res['body'], 'Login') === false) return "Content mismatch";
    return true;
});

test_step("Vendor Dashboard Protection (TC004)", function() {
    $res = curl_get('/vendor/dashboard');
    // Expect 302 Redirect (to login) or 403 Forbidden
    if ($res['code'] !== 302 && $res['code'] !== 403) return "Expected 302/403, got " . $res['code'];
    return true;
});

// 3. Database Integrity Checks
test_step("Products Table Integrity (TC005)", function() use ($dbConfig) {
    $conn = new mysqli($dbConfig['host'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name'], $dbConfig['port']);
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if (!$result) return "Query failed";
    $row = $result->fetch_assoc();
    $conn->close();
    if ($row['count'] >= 0) return true; // Just checking table exists and query works
    return "Invalid count";
});

test_step("Users Table Integrity (TC006)", function() use ($dbConfig) {
    $conn = new mysqli($dbConfig['host'], $dbConfig['user'], $dbConfig['pass'], $dbConfig['name'], $dbConfig['port']);
    $result = $conn->query("SELECT * FROM users LIMIT 1");
    if (!$result) return "Query failed";
    $conn->close();
    return true;
});

echo "\nManual Backend Verification Complete.\n";
