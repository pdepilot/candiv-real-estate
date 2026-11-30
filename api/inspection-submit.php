<?php
declare(strict_types=1); header('Content-Type: application/json; charset=utf-8'); require_once __DIR__.'/../config/database.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');$email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$loc=trim($_POST['location']??'');$date=$_POST['date']??'';$time=trim($_POST['time']??'');
if(!$name||!$phone||!$email||!$loc||!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/',$date)||!$time){http_response_code(422);echo json_encode(['ok'=>false,'message'=>'Please complete all required inspection fields.']);exit;}
$stmt=db()->prepare('INSERT INTO inspections(full_name,phone,email,property_type,property_reference,location,preferred_date,preferred_time,attendees,inspection_type,message) VALUES(?,?,?,?,?,?,?,?,?,?,?)');$stmt->execute([$name,$phone,$email,trim($_POST['property_type']??''),trim($_POST['property_reference']??''),$loc,$date,$time,max(1,(int)($_POST['attendees']??1)),trim($_POST['inspection_type']??'Physical Inspection'),trim($_POST['message']??'')]);echo json_encode(['ok'=>true,'message'=>'Your inspection request has been sent to CANDIV.']);
