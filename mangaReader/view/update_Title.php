<?php 
require '..\model\function.php';
$pdo = connect_db();
$_SESSION['id']=$_GET['id'];
$id=$_SESSION['id'];

$title_id = title_id($pdo, $id);

// $author_id = selectAuthor($pdo, $name);
// var_dump($author_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">
    <form action = "..\controlse\update_title.php" method = "POST" style="max-width: 650px; width:100%;" >

        <h1>Редактировать тайтл</h1>
        
        <div class="mb-3 w-50">
        <input name="id" type="hidden" value="<?= $_GET['id']; ?>">
            <label for="exampleFormControlInput1" class="form-label">Название тайтла</label>
            <input name="name" type="text" class="form-control" id="exampleFormControlInput1" placeholder="" value="<?php echo $title_id['name']; ?>">
        
        <label>Описание</label><br>
        <textarea type="text" name="description" id="" class="form-control" aria-describedby="passwordHelpBlock"><?php echo $title_id['description']; ?></textarea><br>
        
        <!-- <label for="exampleFormControlInput1" class="form-label">Автор</label>
            <input name="author_name" type="text" class="form-control" id="exampleFormControlInput1" placeholder="" value="<?php echo $author_id['author_name']; ?>"><br> -->
        
        <button type="submit" class="btn btn-dark">Редактировать</button><br><br>
        <p><a href="page_Title.php?id=<?php echo $id ?>" class="link-secondary">Назад</a></p>

</div>
    
</form>
</body>
</html>