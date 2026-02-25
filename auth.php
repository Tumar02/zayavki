<?php 
session_start();
require('db.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM students WHERE login='$login' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result)===1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

    header("Location: dashboard.php");
    exit;
}else{
    echo ("<meta charset='utf-8'>");
    echo('Не верный логин или пароль!');
}

}

?>