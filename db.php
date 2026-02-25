<?php 
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'zayavki_db';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die('Ошибка подключения!'.mysqli_connect_error());
}


?>