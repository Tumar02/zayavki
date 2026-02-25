<?php 
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    if ($_SESSION['role']!='admin') {
        header("Location: dashboard.php");
        exit;
    }
    $application_id = intval($_POST['id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $admin_id = $_SESSION['user_id'];

    //Получить старый статус
    $result = mysqli_query($conn, "SELECT status FROM  application WHERE id=$application_id");
    $row = mysqli_fetch_assoc($result);
    $old_status = $row['status'];

    //обновление статуса
    mysqli_query($conn, "UPDATE application SET status='$new_status' WHERE id=$application_id ");

    //запись истории статусов
    mysqli_query($conn, "INSERT INTO  status_history (application_id,old_status,new_status,changed_by, comment)VALUES($application_id, '$old_status', '$new_status', '$admin_id', '$comment')");
}

header("Location: dashboard.php");
exit;



?>