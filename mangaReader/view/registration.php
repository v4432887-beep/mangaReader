<?php
require '..\model\function.php';
connect_db();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>mangaReader</title>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <form action = "..\controlse\registration_users.php" method = "POST" style="max-width: 650px; width:100%;">
        <h1>Регистрация</h1>

        <div class="mb-3 w-50">
    
            <label for="exampleFormControlInput1" class="form-label">Имя</label>
            <input name="name" type="text" class="form-control" id="exampleFormControlInput1" placeholder="Придумайте своё индивидуальное имя">
        
        
            <label for="exampleFormControlInput1" class="form-label">Адрес электронной почты</label>
            <input name="email" type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@gmail.com">
        
        <label for="inputPassword5" class="form-label">Пароль</label>
        <input name="password" type="password" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock">

        <label for="inputPassword5" class="form-label">Повторите Пароль</label>
        <input name="repeat_password" type="password" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock">
        </div>

        <button type="submit" class="btn btn-dark">Зарегистрироваться</button><br><br>
        <p><a href="autorization.php" class="link-secondary">У меня уже есть аккаунт</a></p>

    </form>
</body>
</html>