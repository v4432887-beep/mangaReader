<?php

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
    <form action = "..\controlse\autorization_users.php" method = "POST" style="max-width: 650px; width:100%;">
        <h1>Вход в аккаунт</h1>

        <div class="mb-3 w-50">

        <label for="exampleFormControlInput1" class="form-label">Имя</label>
            <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="">
        
            <label for="exampleFormControlInput1" class="form-label">Адрес электронной почты</label>
            <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
        

        <label for="inputPassword5" class="form-label">Пароль</label>
        <input name="password" type="password" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock"><br>
        
        <button type="submit" class="btn btn-dark">Войти</button><br><br>
        <p><a href="registration.php" class="link-secondary">У меня нет аккаунта</a></p>
        
</div>
    
</form>
</body>
</html>