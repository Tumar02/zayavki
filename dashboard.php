<?php 
session_start();
require('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'student') {
    $sql = "SELECT * FROM application WHERE student_id =$user_id ORDER BY id DESC";
}else{
    $sql = "SELECT  a.*, u.name FROM application a JOIN students u ON a.student_id=u.id ORDER BY a.id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>    
    <h2>Добро пожаловать в личный кабинет вы - <?= $_SESSION['name'] ?> </h2>
    <p>Ваша роль: <?= $_SESSION['role'] ?></p>

    <?php if ($role === 'student'):  ?>
        <h3>Подать заявление!</h3>
        <form action="add_application.php" method="POST">
            <input type="text" name="type" placeholder="укажите тип заявления" required>
            <textarea name="text" required></textarea>
            <button type="submit">Отправить</button>
        </form>
    <?php endif; ?>

    <?php while($app = mysqli_fetch_assoc($result)):  ?>

        <div class="card">
            <?php if ($role==='admin'):  ?>
                <strong>Студент: <?= $app['name'] ?></strong><br>
            <?php endif; ?>

            Тип: <?= $app['type'] ?><br>
            Текст: <?= $app['text'] ?><br>
            Статус: <b><?= $app['status'] ?></b><br>
            Дата: <?= $app['created_at'] ?>
            
             <?php if ($role==='admin'): ?>
    <form action="update_status.php" method="POST">
        <input type="hidden" name="id" value="<?= $app['id'] ?>">
        
        <select name="status" required>
                <option value="">Выберите статус</option>
                <option value="на рассмотрении">на рассмотрении</option>
                <option value="одобрено">одобрено</option>
                <option value="отклонен">отклонен</option>
        </select>
        <textarea name="comment" placeholder="коммент к статусу" required></textarea>
        <button type="submit">Отправить</button>
    </form>
    <?php endif; ?>
            
        </div>
    <?php endwhile; ?>


   


    <br>




    <a href="logout.php">Выйти</a>
</body>
</html>