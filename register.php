<?php
ob_start(); // فعال‌سازی بافر خروجی برای جلوگیری از خطای header
session_start();

require 'db.php'; // فایل اتصال به دیتابیس
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST")
 {
  // بررسی ورودی‌ها
  $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
  $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
  $phone_number = isset($_POST['phone_number']) ? trim($_POST['phone_number']) : '';
  $email = isset($_POST['email']) ? trim($_POST['email']) : '';
  $password = isset($_POST['password']) ? trim($_POST['password']) : '';
  
  // بررسی فیلدها و افزودن خطاها
  if (!preg_match("/^[\p{L}\s]+$/u", $first_name))
  {
    $errors[] = "نام فقط باید شامل حروف و فاصله باشد.";
  }
  elseif (empty($first_name) || str_word_count($first_name)>3)
  {
    $errors[] = "نام کاربری باید حداقل 3   باشد.";
  } 

  // بررسی نام خانوادگی
  if (!preg_match("/^[\p{L}\s]+$/u", $last_name)) {
    $errors[] = "نام خانوادگی فقط باید شامل حروف و فاصله باشد.";
  }
  elseif(empty($last_name) || str_word_count($last_name)>3)
  {
    $errors[] = "نام خانوادگی باید حداقل 3 کلمه باشد.";
  }

  if(!preg_match('/^\d{11}$/', $phone_number)) 
  {
    $errors[] = "شماره همراه باید شامل 11 رقم باشد.";
  }
  if (empty($email))
  {
    $errors[] = "ایمیل نمی‌تواند خالی باشد.";
  }
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
  {
    $errors[] = "ایمیل معتبر نیست.";
  }

  if (empty($password)) 
  {
    $errors[] = "رمز عبور نمی‌تواند خالی باشد.";
  } 
  elseif (strlen($password) < 8)
  {
    $errors[] = "رمز عبور باید حداقل 8 کاراکتر باشد.";
  } 
  elseif (!preg_match('/[A-Z]/', $password)) 
  {
    $errors[] = "رمز عبور باید حداقل یک حرف بزرگ داشته باشد.";
  }
   elseif (!preg_match('/[a-z]/', $password))
  {
    $errors[] = "رمز عبور باید حداقل یک حرف کوچک داشته باشد.";
  }
  elseif (!preg_match('/[0-9]/', $password))
  {
    $errors[] = "رمز عبور باید حداقل یک عدد داشته باشد.";
  }
  elseif (!preg_match('/[\W_]/', $password))
  {
    $errors[] = "رمز عبور باید حداقل یک کاراکتر غیر عددی یا حرفی (مثل @، #، $ ...) داشته باشد.";
  }
  // اگر خطا وجود نداشته باشد، به پایگاه داده اضافه می‌کنیم
  if (count($errors) === 0)
  {
    // هش کردن رمز عبور
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // بررسی اینکه ایمیل در پایگاه داده وجود ندارد
    $stmt_check_email = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt_check_email->bind_param("s", $email);
    $stmt_check_email->execute();
    $stmt_check_email->bind_result($email_count);
    $stmt_check_email->fetch();
    $stmt_check_email->close();

   // اگر خطا وجود داشته باشد، نمایش می‌دهیم و توقف می‌کنیم
  if ($email_count > 0)
  {
    $errors[] = "این ایمیل قبلاً ثبت شده است.";
  } 
  else
  {
    // ایجاد و اجرای کوئری SQL
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, phone_number, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first_name, $last_name, $phone_number, $email, $passwordHash);

  if ($stmt->execute())
  {
    $id = $conn->insert_id;
    // ذخیره اطلاعات در سشن
    $_SESSION['id'] = $conn->insert_id;
    $_SESSION['first_name'] = $first_name;
    $_SESSION['last_name'] = $last_name;
      
    // هدایت به صفحه اصلی
    header("Location: index.php");
    exit();
  } 
  else
  {
    echo "خطا در ثبت‌نام: " . $stmt->error;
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/styleform.css">
    <title>ثبت‌ نام </title>
  </head>
    <body>
      <!-- نمایش خطاها -->
        <?php if (count($errors) > 0): ?>
          <div style="color: red;" class="error-container">
            <?php foreach ($errors as $error): ?>
              <p class="error"><?php echo $error; ?></p>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
          <header>
            <h1>فرم ثبت‌ نام</h1>
          </header>

            <div class="form-container">
              <form id="registerForm"  method="post">
                <label for="first_name">نام</label>
                <input type="text" id="firstName" name="first_name" placeholder="نام خود را وارد کنید"  value="<?php echo htmlspecialchars($first_name); ?>" required><br>

                <label for="last_name">نام خانوادگی</label>
                <input type="text" id="lastName" name="last_name" placeholder="نام خانوادگی خود را وارد کنید"  value="<?php echo htmlspecialchars($last_name); ?>"required><br>

                <label for="phone_number">شماره همراه</label>
                <input type="tel" id="phoneNumber" name="phone_number" placeholder="شماره همراه خود را وارد کنید" value="<?php echo htmlspecialchars( $phone_number); ?>"required maxlength="11" pattern="\d{11}" title=" شماره تلفن باید شامل 11 رقم و شامل عدد باشد"><br>

                <label for="email">ایمیل</label>
                <input type="email" id="email" name="email" placeholder="ایمیل خود را وارد کنید"  value="<?php echo htmlspecialchars($email); ?>" required><br>

                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" placeholder="رمز عبور خود را وارد کنید"  value="<?php echo htmlspecialchars($password); ?>"  required><br>

                <a href="p.php"> ورود به سایت </a>

                <button type="submit" class="btn">ثبت‌ نام</button>
              </form>
            </div>   
    </body>
</html>
