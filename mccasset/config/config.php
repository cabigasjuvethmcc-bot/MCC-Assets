<?php
// Basic configuration for XAMPP localhost
return [
    'db' => [
        'host' => 'localhost',
        'user' => 'root',
        'pass' => '',
        'name' => 'mccasset',
        'port' => 3306,
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'MCC ASSETS',
        'base_url' => '/mccasset', // adjust if installed in different folder
    ],
];
