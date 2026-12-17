<?php
// Homework 10: shared connection, request helpers and page layout.
session_start();
const DB_HOST = '127.0.0.1';
const DB_NAME = 'contact_manager';
const DB_USER = 'root';
const DB_PASS = '';
const GROUPS = ['Family', 'Friends', 'Work', 'Other', 'General'];
$_SESSION['token'] ??= bin2hex(random_bytes(32));
try {
    $port = getenv('CONTACT_DB_PORT') ?: '3306';
    $pdo = new PDO('mysql:host='.DB_HOST.';port='.$port.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES=>false,
    ]);
} catch (PDOException $error) {
    http_response_code(500);
    exit('Database unavailable. Start MySQL and import setup.sql.');
}

function field(array $source, string $name): string {
    return is_string($source[$name] ?? null) ? trim($source[$name]) : '';
}
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function queryContacts(string $sql, array $args = []): PDOStatement {
    global $pdo;
    $statement = $pdo->prepare($sql);
    $statement->execute($args);
    return $statement;
}
function verifyForm(): void {
    if (!hash_equals($_SESSION['token'], field($_POST,'token'))) {
        http_response_code(403);
        exit('Form expired. Open the form again.');
    }
}
function backToList(string $message, string $kind='success'): void {
    $_SESSION['flash'] = [$kind,$message];
    header('Location: index.php',true,303);
    exit;
}
function pageHeader(string $title): void {
    require __DIR__.'/header.php';
}
function requestedContact(): array {
    $id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
    $contact = $id ? queryContacts('SELECT * FROM contacts WHERE id=?',[$id])->fetch() : null;
    if (!$contact) {
        http_response_code(404);
        pageHeader('Contact not found');
        echo '<p>Contact not found.</p><a href="index.php">Back to contacts</a>';
        require __DIR__.'/footer.php';
        exit;
    }
    return $contact;
}