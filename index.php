<?php
declare(strict_types=1);

// Main front controller.
// Keep this file at the site root. It includes header nav footer and loads the requested pages from pages dir for safety.

require_once __DIR__ . '/pages/header.php';
require_once __DIR__ . '/pages/nav.php';

//Build whitelist of available page files from pages dir, only top-level.

$directory = __DIR__ . '/pages';
$files = scandir($directory);
$whitelist = [];

// fetch this, trim, sanitize, make sure only required stuff is allowed, else 404. Do proper whitelisting n fragmentation.

foreach ($files as $f) {
    if ($f === '.' || $f === '..') continue;
    // Only allow PHP files and skip include fragments (header, nav, footer)
    if (is_file("$directory/$f") && pathinfo($f, PATHINFO_EXTENSION) === 'php') {
        //only treat files that are intended as pages, so not header, nav and footer php files
        $basename = pathinfo($f, PATHINFO_FILENAME);
        //reserved fragments that are not pages:
        if (in_array($basename, ['header','nav','footer','bootstrap','db'], true)) continue;
        $whitelist[] = $basename;
    }
}

// Determin requested page, sanitize it
$page = 'landing';
if (!empty($_GET['page'])) {
    // allow only lowercase letter, numbers, dash and underscore
    $requested = strtolower((string) $_GET['page']);
    $requested = preg_replace('/[^a-z0-9_-]/', '', $requested);
    if ($requested !== '') {
        $page = $requested;
    }
}

// If page is allowed and file exists include it, othewise 404.
if (in_array($page, $whitelist, true)) {
    $file = __DIR__ . "/pages/{$page}.php";
    if (is_file($file)) {
        include $file;
    } else {
        include __DIR__ . '/pages/404.php';
    }
} else {
    include __DIR__ . '/pages/404.php';
}

require_once __DIR__ . '/pages/footer.php';
