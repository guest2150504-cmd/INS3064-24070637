<?php
// Local XAMPP installation only. Never replace a different project or import twice.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function installCatalog(string $htdocs, int $port): void
{
    $src = __DIR__.'/product_app';
    $dest = $htdocs.'/INS3064/homework15';
    if (!is_dir($htdocs) || !is_file($src.'/sql/schema.sql')) {
        throw new RuntimeException('Check the XAMPP directory and the product_app folder.');
    }
    $files = [];
    $walk = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
    foreach ($walk as $file) {
        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($src) + 1));
        if (!$file->isFile() || $file->isLink()) continue;
        if (str_starts_with($relative, 'public/uploads/') && !in_array($file->getFilename(), ['.htaccess','.gitkeep'], true)) continue;
        $target = $dest.'/'.$relative;
        if (file_exists($target)) {
            if (!is_file($target) || hash_file('sha256', $target) !== hash_file('sha256', $file->getPathname())) {
                throw new RuntimeException("Different file already exists at $target. Back up and review it first.");
            }
        } else {
            $files[$target] = $file->getPathname();
        }
    }
    $db = new PDO("mysql:host=127.0.0.1;port=$port;charset=utf8mb4", 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $tables = $db->query("SELECT table_name FROM information_schema.tables WHERE table_schema='ins3064_hw15'")->fetchAll(PDO::FETCH_COLUMN);
    if ($tables && array_diff(['categories','products','users','login_attempts'], $tables)) {
        throw new RuntimeException('The existing ins3064_hw15 database is incomplete or belongs to another project. Review it in phpMyAdmin.');
    }
    foreach ($files as $target => $file) {
        $dir = dirname($target);
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException("Cannot create $dir.");
        if (!copy($file, $target)) throw new RuntimeException("Cannot copy $target.");
    }
    if (!$tables) {
        $db->exec(file_get_contents($src.'/sql/schema.sql'));
        echo "Created the Homework 15 tables and sample catalog.\n";
    }
    $count = $db->query('SELECT COUNT(*) FROM ins3064_hw15.products')->fetchColumn();
    echo "Homework 15 is ready. Found $count products.\n";
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    try {
        $apache = @fsockopen('127.0.0.1', 80, $errno, $reason, 2);
        if (!$apache) throw new RuntimeException('Start Apache and MySQL in XAMPP first. Apache should use port 80.');
        fclose($apache);
        installCatalog('C:/xampp/htdocs', 3306);
    } catch (PDOException $e) {
        fwrite(STDERR, "Check MySQL on port 3306 and the local database settings. See README.md. SQL code ".$e->getCode()."\n");
        exit(1);
    } catch (Throwable $e) {
        fwrite(STDERR, $e->getMessage()."\n");
        exit(1);
    }
}
