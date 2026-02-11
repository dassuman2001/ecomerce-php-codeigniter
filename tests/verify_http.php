<?php

$logFile = __DIR__ . '/http_results.txt';
file_put_contents($logFile, "Starting HTTP Verification...\n");

function test_url($url, $expect_code = 200, $expect_content = '') {
    global $logFile;
    $msg = "Testing $url ... ";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false); // No headers in body
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == $expect_code) {
        $msg .= "[PASS] Code $http_code\n";
        if ($expect_content) {
            if (strpos($response, $expect_content) !== false) {
                $msg .= "       [PASS] Found content: '$expect_content'\n";
            } else {
                $msg .= "       [FAIL] Content '$expect_content' NOT found\n";
            }
        }
    } else {
        $msg .= "[FAIL] Expected $expect_code, got $http_code\n";
    }
    file_put_contents($logFile, $msg, FILE_APPEND);
}

test_url('http://localhost:8080/', 200, 'Welcome to Our Marketplace');
test_url('http://localhost:8080/login', 200, 'Login');
test_url('http://localhost:8080/register', 200, 'Register');
test_url('http://localhost:8080/admin/dashboard', 302); // Auths redirect
test_url('http://localhost:8080/vendor/dashboard', 302); // Auths redirect

file_put_contents($logFile, "HTTP Verification Complete.\n", FILE_APPEND);
