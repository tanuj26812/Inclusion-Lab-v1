<?php
// InclusionLabSecured - whitelist + canonicalization
$allowed = [
  'homeS.php',
  'pages/aboutS.php',
  'pages/contactS.php',
  'pages/helpS.php'
];

$page = $_GET['page'] ?? 'homeS.php';

$root = realpath(__DIR__); // /var/www/html
$requested = $root . DIRECTORY_SEPARATOR . $page;
$target = realpath($requested);

if ($target === false || strpos($target, $root) !== 0) {
    http_response_code(400);
    die("<div style='color:#900;font-weight:bold;'>❌ Access denied! Invalid path.</div>");
}

$rel = ltrim(str_replace($root, '', $target), '/');

if (!in_array($rel, $allowed, true)) {
    http_response_code(403);
    die("<div style='color:#900;font-weight:bold;'>❌ Access denied! This action was blocked for security reasons.</div>");
}

include $rel;
?>
<!DOCTYPE html>
<html>
<head>
    <title>InclusionLab - Secured</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        header { background: #006400; color: #fff; padding: 10px; border-radius:6px; }
        nav a { color: #fff; margin: 0 10px; text-decoration: none; font-weight:600; }
        .content { margin-top: 20px; padding: 15px; border: 1px solid #ddd; border-radius:6px; background:#f9f9f9;}
    </style>
</head>
<body>
    <header>
        <h2>InclusionLab (Secured)</h2>
        <nav>
            <a href="?page=homeS.php">Home</a>
            <a href="?page=pages/aboutS.php">About</a>
            <a href="?page=pages/contactS.php">Contact</a>
            <a href="?page=pages/helpS.php">Help</a>
        </nav>
    </header>
    <div class="content">
        <!-- included content appears above -->
    </div>
</body>
</html>
