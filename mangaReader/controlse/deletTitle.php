<?php 
require '..\model\function.php';

$pdo = connect_db();
$id = $_GET['id'];
deletTitle($pdo, $id);
// var_dump($_GET['id']);
header ("Location: ..\index.php");