<?php
$port = getenv('DB_PORT') ?: 3306;
$db = getenv('DB_NAME') ?: 'ins3064_hw12';
return new PDO("mysql:host=127.0.0.1;port=$port;dbname=$db;charset=utf8mb4",
    getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
