<?php
require '..\model\function.php';

$pdo=connect_db();
$name = $_POST['name'];
$description= $_POST['description'];
$id = $_POST['id'];
$author_name = $_POST['author_id'];

insertTitle($pdo, $id, $name, $description, $author_name);
header("Location: ../view/page_Title.php?id=" . $id );

