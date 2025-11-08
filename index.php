<?php
session_start();

// تنظیمات دیتابیس
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_management";

// ایجاد ارتباط با دیتابیس
$conn = new mysqli($servername, $username, $password, $dbname);

// بررسی ارتباط
if ($conn->connect_error) {
    die("ارتباط با دیتابیس برقرار نشد: " . $conn->connect_error);
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($username) || empty($email) || empty($first_name) || empty($last_name) || empty($password) || empty($confirm_password)) {
        $errors[] = 'تمام فیلدها الزامی هستند.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'رمز عبور و تایید رمز عبور مطابقت ندارند.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'نام کاربری تکراری است.';
        }
        $stmt->close();

        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'ایمیل تکراری است.';
        }
        $stmt->close();

        if (empty($errors)) {
            $stmt = $conn->prepare('INSERT INTO users (username, email, first_name, last_name, password) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $username, $email, $first_name, $last_name, $password);

            if ($stmt->execute()) {
                echo "<script>
                        alert('با موفقیت ثبت‌ نام شدید.');
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 500);
                    </script>";
                exit();
            } else {
                $errors[] = 'خطا در ثبت اطلاعات. لطفا دوباره تلاش کنید.';
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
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
            background: linear-gradient(137deg, rgba(34,193,195,1) 0%, rgba(253,187,45,1) 100%);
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
            background: rgba(255, 255, 255, 0.15);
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
<body>
    <div class="container mx-auto">
        <h2 class="text-center">ثبت نام</h2>
        <?php
        if (!empty($errors)) {
            echo '<div class="alert alert-danger">'.implode('<br>', $errors).'</div>';
        }
        ?>
        <form action="index.php" method="post" class="px-3 py-2 rounded my-2">
            <div class="mb-3 form-floating">
                <label for="username">نام کاربری:</label>
                <input type="text" name="username" id="username" class="form-control"  required>
            </div>
            <div class="mb-3 form-floating">
                <label for="email">ایمیل:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3 form-floating">
                <label for="first_name">نام:</label>
                <input type="text" name="first_name" id="first_name" class="form-control" required>
            </div>
            <div class="mb-3 form-floating">
                <label for="last_name">نام خانوادگی:</label>
                <input type="text" name="last_name" id="last_name" class="form-control" required>
            </div>
            <div class="mb-3 form-floating">
                <label for="password">رمز عبور:</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3 form-floating">
                <label for="confirm_password">تایید رمز عبور:</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">ثبت نام</button>
            <p class="mt-3 text-center">آیا حسابی دارید؟ <a href="login.php" class="link-success"> وارد </a>شوید.</p>
        </form>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
