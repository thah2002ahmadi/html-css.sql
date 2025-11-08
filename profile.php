<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_management";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("ارتباط با دیتابیس برقرار نشد: " . $conn->connect_error);
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_account'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $stmt->close();
    session_destroy();
    echo "<script>alert('حساب شما حذف شد'); setTimeout(function(){ window.location.href = 'index.php'; }, 500);</script>";
    exit();
}
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare('SELECT username, email, first_name, last_name FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $first_name, $last_name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>صفحه کاربری</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" rel="stylesheet">
    <!-- link font -->
    <link rel="stylesheet" href="https://dl.daneshjooyar.com/mvie/Moodi_Hamed/assets/css/font-yekanbakh-vf.css">
    <!-- css -->
    <style>
        body {
            font-family: "YekanBakh" !important;
            background: rgb(131,58,180);
            background: linear-gradient(286deg, rgba(131,58,180,1) 0%, rgba(76,155,209,1) 50%, rgba(252,176,69,1) 100%);
            animation: gradient 15s ease infinite;
            direction: rtl;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            max-width: 500px;
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #333333;
            text-align: center;
        }
        .avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body class="p-4">
<div class="container mx-auto text-light">
    <h2 class="pb-5 text-center">صفحه کاربری</h2>
    <img src="https://www.w3schools.com/w3images/avatar2.png" class="avatar">
    <p><strong>نام کاربری:</strong> <?php echo htmlspecialchars($username); ?></p>
    <p><strong>ایمیل:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>نام:</strong> <?php echo htmlspecialchars($first_name); ?></p>
    <p><strong>نام خانوادگی:</strong> <?php echo htmlspecialchars($last_name); ?></p>
    <form action="profile.php" method="post">
        <button type="submit" name="logout" class="btn btn-warning mt-5">خروج</button>
        <button type="submit" name="delete_account" class="btn btn-outline-danger mt-5">حذف حساب کاربری</button>
    </form>
</div>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.bundle.min.js"></script>
</body>
</html>