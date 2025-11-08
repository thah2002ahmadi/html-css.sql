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
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $errors[] = 'نام کاربری و رمز عبور الزامی هستند.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id, password FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $stored_password);
            $stmt->fetch();
            if ($password === $stored_password) {
                $_SESSION['user_id'] = $id;
                echo "<script>
                        alert('با موفقیت وارد شدید.');
                        setTimeout(function() {
                            window.location.href = 'profile.php';
                        }, 500);
                    </script>";
                exit();
            } else {
                $errors[] = 'نام کاربری یا رمز عبور اشتباه است.';
            }
        } else {
            $errors[] = 'نام کاربری یا رمز عبور اشتباه است.';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ورود</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" rel="stylesheet">
    <!-- link font -->
    <link rel="stylesheet" href="https://dl.daneshjooyar.com/mvie/Moodi_Hamed/assets/css/font-yekanbakh-vf.css">
    <!-- css -->
    <style>
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
            font-family: "YekanBakh" !important;
            background: rgb(34,193,195);
            background: linear-gradient(45deg, rgba(34,193,195,1) 0%, rgba(253,187,45,1) 100%);
            animation: gradient 15s ease infinite;
            direction: rtl;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
        }

        .container {
            max-width: 500px;
            background: rgba(0, 0, 0, 0.15);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #333333;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body class="p-4">
<div class="container mx-auto text-light">
    <h2 class="text-center">ورود</h2>
    <?php
    if (!empty($errors)) {
        echo '<div class="alert alert-danger">'.implode('<br>', $errors).'</div>';
    }
    ?>
    <form action="login.php" method="post" class="px-3 py-2 rounded my-2">
        <div class="mb-3 form-floating">
            <input type="text" name="username" id="username" class="form-control" placeholder="نام کاربری" required>
        </div>
        <div class="mb-3 form-floating">
            <input type="password" name="password" id="password" class="form-control" placeholder="رمز عبور" required>
        </div>
        <button type="submit" class="btn btn-success w-100">ورود</button>
        <p class="mt-3 text-center">میتوانید اینجا <a href="index.php" class="link-warning"> ثبت نام </a>کنید.</p>
    </form>
</div>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
