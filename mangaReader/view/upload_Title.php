<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <form action = "..\controlse\upload.php" method = "POST" style="max-width: 650px; width:100%;" enctype="multipart/form-data" >
        <h1>Добавить тайтл</h1>

        <div class="mb-3 w-50">
        
            <label for="exampleFormControlInput1" class="form-label">Название тайтла</label>
            <input name="name" type="text" class="form-control" id="exampleFormControlInput1" placeholder="">
        

        <label for="inputPassword5" class="form-label">Обложка</label>
        <input name="cover_image" type="file" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock">
        <div id="passwordHelpBlock" class="form-text">
        </div>
        <label>Описание</label><br>
        <textarea type="text" name="description" id="" class="form-control" aria-describedby="passwordHelpBlock"></textarea><br>
        <label for="exampleFormControlInput1" class="form-label">Автор</label>
            <input name="author_name" type="text" class="form-control" id="exampleFormControlInput1" placeholder=""><br>
            <label for="exampleFormControlInput1" class="form-label">Жанры</label>
            <input name="name_genres" type="text" class="form-control" id="exampleFormControlInput1" placeholder=""><br>
        <button type="submit" class="btn btn-dark">Добавить</button><br><br>
</div>
</form>
</body>
</html>
