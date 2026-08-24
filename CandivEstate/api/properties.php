<?php
declare(strict_types=1); header('Content-Type: application/json; charset=utf-8'); require_once __DIR__.'/../config/database.php';
$type=$_GET['type']??null;$sql="SELECT id,reference_no,title,property_type,listing_type,location,state,price,bedrooms,bathrooms,plots,description,title_document,featured,cover_image,video_path,created_at FROM properties WHERE status='active'";$params=[];
if($type && in_array($type,['building','apartment','land','commercial'],true)){$sql.=' AND property_type=?';$params[]=$type;}$sql.=' ORDER BY featured DESC, created_at DESC';$s=db()->prepare($sql);$s->execute($params);echo json_encode(['ok'=>true,'properties'=>$s->fetchAll()],JSON_UNESCAPED_SLASHES);
