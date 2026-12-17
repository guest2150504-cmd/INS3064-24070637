<?php
return [
    'host' => getenv('CONTACT_DB_HOST') ?: '127.0.0.1',
    'port' => getenv('CONTACT_DB_PORT') ?: '3306',
    'name' => getenv('CONTACT_DB_NAME') ?: 'contact_manager',
    'user' => getenv('CONTACT_DB_USER') ?: 'root',
    'password' => getenv('CONTACT_DB_PASSWORD') ?: '',
];
