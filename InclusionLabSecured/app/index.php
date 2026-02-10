<?php
$allowed=['homeS.php','pages/aboutS.php','pages/contactS.php','pages/helpS.php'];
$page = $_GET['page'] ?? 'homeS.php';
$root = realpath(__DIR__);
$target = realpath($root . DIRECTORY_SEPARATOR . $page);
$err = "<div style='color:#900;font-weight:bold;'>❌ Access denied!</div>";
$safe=false;
if ($target !== false && strpos($target,$root)===0){
  $rel = ltrim(str_replace($root,'',$target),'/');
  if (in_array($rel,$allowed,true)) { $safe=true; $inc=$rel; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>InclusionLab (Secured)</title>
<style>body{font-family:Arial;margin:20px}header{background:#006400;color:#fff;padding:10px;border-radius:6px;}nav a{color:#fff;margin:0 10px;text-decoration:none;} .content{margin-top:20px;padding:15px;border:1px solid #ddd;border-radius:6px;background:#f9f9f9}</style></head>
<body>
<header><h2>InclusionLab (Secured)</h2><nav><a href='?page=homeS.php'>Home</a><a href='?page=pages/aboutS.php'>About</a><a href='?page=pages/contactS.php'>Contact</a><a href='?page=pages/helpS.php'>Help</a></nav></header>
<div class='content'><?php if($safe){ include $inc; } else { echo $err; } ?></div></body></html>
