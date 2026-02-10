<?php
$page = $_GET['page'] ?? 'home.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>InclusionLab - Vulnerable</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        header { background: #8b0000; color: #fff; padding: 10px; }
        nav a { color: #fff; margin: 0 10px; text-decoration: none; }
        .content { margin-top: 20px; padding: 15px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <header>
        <h2>InclusionLab (Vulnerable)</h2>
        <nav>
            <a href="?page=home.php">Home</a>
            <a href="?page=pages/about.php">About</a>
            <a href="?page=pages/contact.php">Contact</a>
            <a href="?page=pages/help.php">Help</a>
        </nav>
    </header>
    <div class="content">
        <?php include $page; ?>
    </div>
</body>
</html>
