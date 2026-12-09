<?php
require_once __DIR__.'/../db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$name=trim($_POST['name']??'');$email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);$password=$_POST['password']??'';$confirm=$_POST['confirm_password']??($_POST['confirmPassword']??'');
if($name===''||!$email||strlen($password)<8||($confirm!==''&&!hash_equals($password,$confirm))){http_response_code(422);exit('Please provide a name, valid email and password of at least 8 characters; passwords must match.');}
$hash=password_hash($password,PASSWORD_DEFAULT);
try{$s=$conn->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)');$s->bind_param('sss',$name,$email,$hash);$s->execute();header('Location: ../pages/login.html?registered=1');exit;}catch(mysqli_sql_exception $ex){http_response_code($ex->getCode()===1062?409:500);exit($ex->getCode()===1062?'That email address is already registered.':'Registration could not be completed.');}
