<?php
session_start();
require '..\model\function.php';
$pdo =connect_db();
$user_info = checkAuthorizedUser($pdo, $_POST['name'], $_POST['password']);
// var_dump($users_info);

if(isset($user_info)){
    $_SESSION['user_info'] = $user_info;
    
    header('Location: ../index.php');
    exit();
}else{
    header('Location: ../view/autorization.php');
    exit(); 
}