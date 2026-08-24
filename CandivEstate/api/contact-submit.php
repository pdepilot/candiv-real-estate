<?php
declare(strict_types=1); header('Content-Type: application/json; charset=utf-8'); require_once __DIR__.'/../config/database.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['ok'=>false,'message'=>'Method not allowed']);exit;}
$name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');$email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$type=trim($_POST['enquiry_type']??'');$loc=trim($_POST['preferred_location']??'');$msg=trim($_POST['message']??'');
$min=($_POST['min_budget']??'')!==''?(float)$_POST['min_budget']:null;$max=($_POST['max_budget']??'')!==''?(float)$_POST['max_budget']:null;
if(!$name||!$phone||!$email||!$type||!$msg||($min!==null&&$max!==null&&$min>$max)){http_response_code(422);echo json_encode(['ok'=>false,'message'=>'Please complete the form correctly.']);exit;}
$stmt=db()->prepare('INSERT INTO contacts(full_name,phone,email,enquiry_type,preferred_location,min_budget,max_budget,message,ip_address) VALUES(?,?,?,?,?,?,?,?,?)');$stmt->execute([$name,$phone,$email,$type,$loc?:null,$min,$max,$msg,$_SERVER['REMOTE_ADDR']??null]);echo json_encode(['ok'=>true,'message'=>'Thank you. Your enquiry has been received by CANDIV Real Estate.']);
