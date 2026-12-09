<?php
require_once __DIR__.'/../db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);$password=$_POST['password']??'';
if(!$email||$password===''){http_response_code(422);exit('Enter a valid email address and password.');}
$s=$conn->prepare('SELECT id,password FROM users WHERE email=?');$s->bind_param('s',$email);$s->execute();$user=$s->get_result()->fetch_assoc();
if(!$user||!password_verify($password,$user['password'])){http_response_code(401);exit('Invalid email or password.');}
session_regenerate_id(true);$_SESSION['user_id']=(int)$user['id'];$_SESSION['last_activity']=time();header('Location: ../pages/profile.php');exit;
