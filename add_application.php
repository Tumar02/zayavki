<?php 
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $_SESSION['user_id'];
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $text = mysqli_real_escape_string($conn, $_POST['text']);

    $sql = "INSERT INTO application (student_id, type, text) VALUES ($student_id, '$type', '$text')";

    mysqli_query($conn, $sql);
}

header("Location: dashboard.php");
exit;

?>