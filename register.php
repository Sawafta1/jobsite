<?php
include 'db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $birthdate = $_POST['birthdate'];
    $phone = $_POST['phone'];

    if ($name && $password && $birthdate && $phone) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO subscribers (name, password, birthdate, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $hash, $birthdate, $phone);

        if ($stmt->execute()) $msg = "تم إنشاء الحساب بنجاح!";
        else $msg = "حدث خطأ أثناء التسجيل.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>الاشتراك</title>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h2>الاشتراك</h2>
    <p class="msg"><?php echo $msg; ?></p>

    <form method="post">
        <label>اسم المستخدم</label>
        <input type="text" name="name" required>

        <label>كلمة المرور</label>
        <input type="password" name="password" required>

        <label>تاريخ الميلاد</label>
        <input type="date" name="birthdate" required>

        <label>الهاتف</label>
        <input type="text" name="phone" required>

        <button type="submit">إنشاء حساب</button>
    </form>
</div>
</body>
</html>
