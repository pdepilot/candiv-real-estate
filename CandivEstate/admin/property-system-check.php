<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../config/auth.php';
require_admin();
$pdo=db();
$propertyCount=(int)$pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$activeCount=(int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='active'")->fetchColumn();
$imageCount=(int)$pdo->query("SELECT COUNT(*) FROM property_images")->fetchColumn();
$imgDir=__DIR__.'/../uploads/properties/images';
$videoDir=__DIR__.'/../uploads/properties/videos';
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Property System Check | CANDIV</title>
<style>body{font-family:Arial;background:#f5f5f2;color:#17242d;margin:0}.wrap{width:min(850px,92%);margin:40px auto}.card{background:#fff;border:1px solid #ddd;padding:25px;margin:15px 0}.ok{color:#267246}.bad{color:#a43f3f}a{color:#8b672e}</style></head>
<body><div class="wrap"><p><a href="admin-dashboard.php">← Admin Dashboard</a></p><h1>Property System Check</h1>
<div class="card"><strong>Total database properties:</strong> <?=$propertyCount?><br><strong>Active properties visible to website visitors:</strong> <?=$activeCount?><br><strong>Stored property gallery images:</strong> <?=$imageCount?></div>
<div class="card"><strong>Image upload directory:</strong> <span class="<?=is_dir($imgDir)&&is_writable($imgDir)?'ok':'bad'?>"><?=is_dir($imgDir)?(is_writable($imgDir)?'Ready & writable':'Exists but is not writable'):'Will be created on first upload'?></span><br>
<strong>Video upload directory:</strong> <span class="<?=is_dir($videoDir)&&is_writable($videoDir)?'ok':'bad'?>"><?=is_dir($videoDir)?(is_writable($videoDir)?'Ready & writable':'Exists but is not writable'):'Will be created on first upload'?></span></div>
<div class="card"><a href="upload-property.php">Upload a Property</a> · <a href="../index.html" target="_blank">Open Homepage</a> · <a href="../properties.html" target="_blank">Open Properties Page</a></div>
</div></body></html>