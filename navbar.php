<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<nav>
    <div>
        <a href="index.php">الرئيسية</a>
    </div>

    <div>
        <?php if (isset($_SESSION['subscriber_id'])): ?>
            <span>مرحباً، <?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <a href="apply.php">التقدّم لوظيفة</a>
            <a href="my_applications.php">طلباتي</a>
            <a href="manage_jobs.php">تغيير الشواغر</a>
            <a href="logout.php">تسجيل خروج</a>
        <?php else: ?>
            <a href="register.php">الاشتراك</a>
            <a href="login.php">تسجيل الدخول</a>
        <?php endif; ?>
    </div>
</nav>
