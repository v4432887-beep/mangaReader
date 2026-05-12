<?php
function connect_db(){
  return  new PDO('mysql:host = localhost;dbname=p', 'root', '');
}


function loadingUsers($pdo, $data){
  var_dump($data);
    $sql = "INSERT INTO `users`(`name`, `email`, `password`) VALUES (:name, :email, :password)";

    $stmt = $pdo -> prepare($sql);
    $result = $stmt -> execute([':name' => $data['name'],
    ':email' => $data['email'],
    ':password' => $data['password']
    ]);

    // var_dump($result);
    $user_id = $pdo -> lastInsertId();

    $stmt = $pdo -> prepare("SELECT id, name FROM users WHERE id = :id");
    $stmt -> execute([':id' => $user_id]);
    $user_info = $stmt -> fetch(PDO::FETCH_ASSOC);
    return [
      'users_id' => $user_info['id'],
      'user_id' => $user_info['id']
    ];
    }

    function checkAuthorizedUser($pdo, $name, $password) {

    try {
        $sql = "SELECT id, password, name FROM users WHERE name = :name";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
           
            if (password_verify($password, $user['password'])) {
                $response = [
                    'user_id' => $user['id'],
                ];
                return $response;
                
            }
        }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}

function getUserById($pdo, $id) {
    $sql = "SELECT * FROM users WHERE users.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


    function uploudImage($image, $uploadDir = '../image/'){
      $extension = pathinfo($image['name'], PATHINFO_EXTENSION);
      $filename = uniqid('', true) . '.' . $extension;
    $fullPath = $uploadDir . $filename;
    
    move_uploaded_file($image['tmp_name'], $fullPath);
    
    return $filename; 
    }

function insertGenres($pdo, $name_genres){
  $sql = "INSERT INTO genres(name_genres) VALUES(:name_genres)";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute(['name_genres' => $name_genres]);
  return $pdo -> lastInsertId();
}


function uploadTitle($pdo, $id, $file, $description, $genres, $author_name){
  $image_path = uploudImage($file);
  $sql = "INSERT INTO `title` (`name`, `cover_image`, `description`, `genre_id`, `author_id`) 
    VALUES (:name, :cover_image, :description, :genre_id, :author_id)";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute([
      'name' => $id,
      'cover_image' => $image_path,
      'description' => $description,
      'genre_id' => $genres,
      'author_id' => $author_name
      ]);
}
function select($pdo){
  $sql = "SELECT id, name, cover_image FROM `title`";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute();
  return $stmt-> fetchAll(PDO::FETCH_ASSOC);
}

function pageTitle($pdo, $id){
  $sql = "SELECT title.cover_image, title.name, title.description, genres.name_genres, authors.author_name
FROM title
JOIN authors ON title.author_id = authors.id
JOIN genres ON title.genre_id = genres.id
WHERE title.id = :id";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute(['id' => $id]);
  return $stmt-> fetch(PDO::FETCH_ASSOC);
  }


  //SELECT title.cover_image, title.name, authors.author_name, title.description, genres.name_genres 
  //   FROM title JOIN authors ON title.author_id = authors.id, 
  //   JOIN genres ON title.genre_id = genres.id
  //   WHERE title.id = :id;

  function title_id($pdo, $id){
  $sql = "SELECT * FROM `title` WHERE id=:id";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute(['id' => $id]);
  return $stmt-> fetch(PDO::FETCH_ASSOC);
}

function insertTitle($pdo, $id, $name, $description, $author_name){
  $sql = "UPDATE `title` SET name=:name, description=:description WHERE id = :id;";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute(['id' => $id,
  'name' => $name,
  'description' => $description,
  ]);
}

function deletTitle($pdo, $id){
  $sql = "DELETE FROM `title` WHERE id=:id";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute(['id' => $id]);
}

function selectAuthor($pdo, $name){ 
  $sql = "SELECT id, author_name FROM authors";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute([':author_name' => $name]);
  return $stmt-> fetch(PDO::FETCH_ASSOC);
 }

function updateAuthor($pdo, $name, $id){
  $sql = "UPDATE `authors` SET author_name = :author_name WHERE id = :id;";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute(['id' => $id,
  ':author_name' => $name
  ]);
  
}

function joinAuthor($ppdo, $name){
  $sql = 'SELECT id, author_name FROM authors WHERE author_name = :author_name';
  $stmt = $ppdo -> prepare($sql);
  $stmt -> execute([':author_name'=> $name]);
  return $stmt->fetch(PDO::FETCH_ASSOC);
}

function selectAuthorById($pdo, $author_id){ 
  $sql = "SELECT author_name FROM authors WHERE id = :id";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute([':id' => $author_id]);
  return $stmt-> fetch(PDO::FETCH_ASSOC);
 }






function checkAuthorIsDb($pdo, $author_name) {
  $stmt = $pdo->prepare("SELECT id FROM authors WHERE authors.author_name = :name");
  $stmt->execute([":name" => $author_name]);
  return $stmt->fetch(PDO::FETCH_ASSOC)['id'];
}

function insertAuthor($pdo, $name) {
  $sql = "INSERT INTO authors(`author_name`) VALUES (:author_name)";
  $stmt = $pdo -> prepare($sql);
  $stmt -> execute([':author_name' => $name]);
  return $pdo -> lastInsertId();
}

function checkGenresIsDb($pdo, $name_genres) {
  $stmt = $pdo->prepare("SELECT id FROM genres WHERE genres.name_genres = :name_genres");
  $stmt->execute([":name_genres" => $name_genres]);
  return $stmt->fetch(PDO::FETCH_ASSOC)['id'];
}