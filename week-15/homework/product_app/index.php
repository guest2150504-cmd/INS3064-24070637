<?php
require_once __DIR__.'/app/core/Security.php';
Security::headers();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    http_response_code(403);
    exit('403 Forbidden. Submit a form from the application.');
}
header('Location: public/', true, 302);
exit;
