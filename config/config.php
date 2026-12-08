<?php
/**
 * Application configuration
 * Abdul Wasay — Portfolio
 *
 * Edit the database credentials below to match your local setup.
 * Default XAMPP values: host=127.0.0.1, user=root, pass=(empty)
 */

declare(strict_types=1);

return [
    'app' => [
        'name'        => 'Abdul Wasay — Full Stack Web Developer',
        'short_name'  => 'AW.',
        'description' => 'Portfolio of Abdul Wasay, Full Stack Web Developer based in Karachi, Pakistan.',
        'timezone'    => 'Asia/Karachi',
        'debug'       => true, // set false in production
    ],

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'abdul_portfolio',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],

    // Default admin account created by install.php
    // (password is hashed on install — change it after first login)
    'admin' => [
        'username' => 'admin',
        'email'    => 'aw3922179@gmail.com',
        'password' => 'Admin@12345',
    ],

    'contact' => [
        'max_per_hour'   => 5,   // submissions allowed per session per hour
        'min_seconds'    => 3,   // minimum time a human needs to fill the form
        'max_message'    => 5000,
    ],
];
