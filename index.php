<?php
    session_start(); // شروع سشن
    require 'db.php'; // اتصال به دیتابیس
?>


<!DOCTYPE html>
<html lang="fa">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>مدیریت تسک‌ها</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <div class="container"></div>
        <h1>لیست کارها</h1>

    <!-- دریافت تسک‌های کاربر از دیتابیس -->
    <?php 
    if (isset($_SESSION['id'])) 
    {
        $user_id = $_SESSION['id']; // دریافت شناسه کاربر از سشن
        $stmt = $conn->prepare("SELECT * FROM todos WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    else
    {
            $result = null; // اگر کاربر وارد نشده باشد، متغیر result برابر null می‌شود
    }
    ?>

    <!-- نمایش نام کاربر و فرم افزودن تسک جدید -->
    <?php if(isset($_SESSION['first_name']) && isset($_SESSION['last_name'])&& isset($_SESSION['id'])): ?>

    <div class="user-info">

        <span id="pp"><?php echo $_SESSION['first_name'] . " " . $_SESSION['last_name']; ?></span>

    <!-- فرم افزودن تسک جدید -->
    <form action="add.php" method="POST">
        <input type="text" name="title" required placeholder="تسک جدید">
        <button type="submit" class="v">افزودن</button>
    </form>
    </div>
  
    <!-- نمایش لیست تسک‌های کاربر -->
    <?php if ($result && $result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>

    <div class="task <?= $row['status'] ? 'done' : '' ?>">
    <span><?= htmlspecialchars($row['title']) ?></span>

<!-- دکمه تغییر وضعیت -->
<form action="toggle.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="toggle-btn">

    <?= $row['status'] ? "برگرداندن به انجام نشده" : "✅ انجام شد" ?>
    </button>
</form>

<!-- دکمه ویرایش -->
<form action="edit.php" method="GET" style="display:inline;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="edit-btn">ویرایش</button>
</form>

<!-- دکمه حذف -->
<form action="delete.php" method="POST" style="display:inline;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="delete-btn">حذف</button>
</form>
    </div>
<?php endwhile; ?>

<?php else: ?>
    <p>هیچ تسکی پیدا نشد.</p>
<?php endif; ?>

<!-- اگر کاربر وارد نشده بود، دکمه‌های ورود و ثبت‌نام را نمایش بده -->
<?php else: ?>
<form action="login.php" method="POST">
    <input type="hidden" name="login" value="login">
    <button type="submit" class="s">ورود</button>
</form>

<form action="register.php" method="POST">
    <input type="hidden" name="register" value="register">
    <button type="submit" class="q">ثبت‌نام</button>
</form>
<?php endif; ?>

<hr>

<!-- دکمه خروج -->
<?php if (isset($_SESSION['id'])): ?>
<form action="logout.php" method="POST">
    <button type="submit" class="o">خروج</button>
</form>
<?php endif; ?>

    </body>
</html>
