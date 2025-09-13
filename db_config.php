<?php
// Database credentials - DO NOT commit this file to version control
// Define environment
define('ENVIRONMENT', 'development'); // Change to 'production' in production

// Base configuration
$config = [
    'development' => [
        'host' => '127.0.0.1', // Changed from 'localhost' to IP address
        'user' => 'root',
        'pass' => '',
        'name' => 'lost_and_found'
    ],
    'production' => [
        'host' => '127.0.0.1', // Changed from 'localhost' to IP address
        'user' => '', // Set production credentials
        'pass' => '', // Set production credentials
        'name' => 'lost_and_found'
    ]
];

// Return the appropriate configuration based on environment
return $config[ENVIRONMENT];