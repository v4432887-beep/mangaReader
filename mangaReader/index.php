<?php
session_start();
require 'model\function.php';
// print_r();
$pdo = connect_db();

if (isset($_SESSION['user_info']['user_id'])) {
    $user = getUserById($pdo, $_SESSION['user_info']['user_id']);
}

$title = select($pdo);


// include "view/main_page.php"
// var_dump($title);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>

<form action="#" type="POST" enctype="multipart/form-data">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Панель навигации</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Переключатель навигации">
          <span class="navbar-toggler-icon"></span>
        </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          
          <li class="nav-item">
            <a class="nav-link" href="..\view\registration.php">Регистрация</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="..\view\upload_Title.php">Добавить тайтл</a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link" href=""><?= $user['name'] ?></a>
          </li>

        </ul>
      </div>
      </div>
    </nav>
<div class="card-group " style="width: auto">
  <?php foreach($title as $t):?>
<div class="col-md-auto mb-4" style="width: 100">
  <a href="..\view\page_Title.php?id=<?php echo htmlspecialchars($t['id']);?>" type="button" class="card" style="width: auto">
    <img src="image/<?= $t['cover_image'];?>" class="card-img-top" alt="обложка" style="width: 180px; height: 240px">
    <div class="card-body" >
  <p  class="card-text text-center" style="width: 100%; height: auto"> <?php echo $t['name']; ?></p>
</div>
  </a>
  
</div>

  <?php endforeach; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</form>
</body>
</html>
