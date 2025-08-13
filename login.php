<?php
ob_start();
session_start();

require 'db.php'; // اتصال به دیتابیس

$error_message = ''; // متغیر برای نمایش پیام خطا
   // بررسی اینکه فرم ارسال شده است
if ($_SERVER["REQUEST_METHOD"] == "POST")
    { 
    $email = isset($_POST['email']) ? filter_var (trim($_POST['email']),FILTER_SANITIZE_EMAIL) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    // اگر ایمیل خالی باشد، خطا نمایش داده شود
    if (empty($email) || empty($password)) 
    {
        $error_message = "لطفاً ایمیل و رمز عبور را وارد کنید!";
    } 
    else 
    {
        $stmt = $conn->prepare("SELECT id, first_name, last_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

    // بررسی رمز عبور
    if (password_verify($password, $user['password']))
    {
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['id'] = $user['id'];

        // هدایت به صفحه اصلی
        header("Location: index.php");
        exit();
    }
    else 
    {
        $error_message = "رمز عبور اشتباه است!";
    }
    }
    else
    {
        $error_message = "کاربری با این ایمیل یافت نشد!";
    }

        $stmt->close();
    }
        $conn->close();
    }
?>

<!DOCTYPE html>
<html lang="fa">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
  <title>ورود</title>
</head>
    <body>
        <h1>ورود</h1>
        <?php if (!empty($error_message)): ?>
            <p style="color: red;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form  method="post">
            <label for="email">ایمیل:</label>
            <input type="email" name="email" required id="email">
            <br><br>

            <label for="password">رمز عبور:</label></br>
            <input type="password" name="password"  id="password" required>
            <br><br>
            
            <button type="submit">ورود</button>

        </form>
    </body>
</html>
