<?php
session_start();
require '..\model\function.php';
$pdo =connect_db();

//проверка существует ли такой пользователь с такой же почтой и Именем
$sql = "SELECT * FROM users WHERE name = :name OR email = :email";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(":name", $_POST['name']);
$stmt->bindParam(":email", $_POST['email']);
$stmt->execute();

// Проверка - совпадают ли пароли
if ($_POST['password'] != $_POST['repeat_password'] || $stmt->rowCount() > 0) {
    http_response_code(422);
    header('Location: ../view/registration.php');
} else {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $data = [
        'name' => $_POST['name'],
        'password' => $password,
        'email' => $_POST['email'],
    ];
    $user_info = loadingUsers($pdo, $data);
    if (isset($_POST['remember_me'])) {
        $_SESSION['user_info'] = $user_info;
            }
        // print_r($user_info);
      
        header("Location: ../index.php");    
        }
 


// loadingUsers($pdo);

// <pre>
// <?php
// print_r ($_POST);
// </pre> 