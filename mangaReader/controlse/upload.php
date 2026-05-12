<?php
require '..\model\function.php';
$pdo=connect_db();



$author_name = $_POST['author_name'];
$author_id = checkAuthorIsDb($pdo, $author_name);
if (empty($author_id)) {
    $author_id = insertAuthor($pdo, $author_name);
}

$name_genres = $_POST['name_genres'];
$genre_id = checkGenresIsDb($pdo, $name_genres);

   $genres = insertGenres($pdo, $name_genres);

// var_dump($name_genres);


$id=$_POST['name'];
$file = $_FILES['cover_image'];

uploadTitle($pdo, $id, $_FILES['cover_image'], $_POST['description'], $genres, $author_id);


// print_r($name);

header ('Location: ../');
?> 

