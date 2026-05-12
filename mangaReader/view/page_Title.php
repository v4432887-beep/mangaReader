<?php 
session_start();
require '..\model/function.php';
$pdo = connect_db();
$id = $_GET['id'] ?? null;

if(isset($_GET['id'])) {
  $_SESSION['title_id'] = $_GET['id'];
}

$page = pageTitle($pdo, $id);
// var_dump($page);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="style.css"> -->
    <title>Document</title>
</head>
<body>
  <form action="#" method="POST" enctype="multipart/form-data">
    <div class="row">
  <div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    
    <div class="container-fluid">
      <a class="navbar-brand" href="..\index.php">Панель навигации</a>
      <div class="btn-group dropstart">
  <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Изменения</button> 
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="..\view\update_Title.php?id=<?php echo htmlspecialchars($id);?>">Редактировать тайтл</a></li>
    <!-- <li><a class="dropdown-item" href="#">Добавить Персонажа</a></li>
    <li><a class="dropdown-item" href="#">Указать автора</a></li> -->
    <li><a class="dropdown-item" href="../controlse/deletTitle.php?id=<?php echo htmlspecialchars($id); ?>">Удалить тайтл</a></li>
  </ul>
</div>
</div>  
</nav>
</div><br>
</div>


<div class="card">
  <div class="row">
    

    <div class="col-md-4">
      <img src="../image/<?= $page['cover_image'];?>" class="img-fluid rounded-start" alt="..."><br><br>
      <div class="d-grid gap-2 col-6 ms-3" style="width: 205px;">
  <button class="btn btn-primary" type="button">Начать читать</button><br>
  
</div>
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h1 class="card-title"><?php echo $page['name']; ?></h1><br>
        <p class="card-text"><?php echo $page['description']; ?></p>
        
        <h5>Автор</h5>
        <a><?php echo $page['author_name']; ?></a>
        
        <h5>Жанры</h5>
        <p class="card-text"><?php echo $page['name_genres']; ?></p>
      </div>
    </div>
  </div>
  
</div>

</form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>