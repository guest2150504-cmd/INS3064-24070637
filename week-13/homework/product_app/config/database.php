<?php
$port = getenv('DB_PORT') ?: 3306;
$name = getenv('DB_NAME') ?: 'ins3064_hw13';
return [
    'dsn' => "mysql:host=127.0.0.1;port=$port;dbname=$name;charset=utf8mb4",
    'user' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
];
