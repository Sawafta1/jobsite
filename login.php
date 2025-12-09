<?php
include 'db.php';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM subscribers WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['subscriber_id'] = $user['subscriber_id'];
            $_SESSION['name'] = $user['name'];
            header("Location: index.php");
        } else $msg = "كلمة المرور خاطئة!";
    } else $msg = "المستخدم غير موجود!";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="prism/prism.css">

    <title>تسجيل الدخول</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="prism-container"></div>

<div class="container">
    <h2>تسجيل الدخول</h2>
    <p class="msg"><?php echo $msg; ?></p>

    <form method="post">
        <label>الاسم</label>
        <input type="text" name="name" required>

        <label>كلمة المرور</label>
        <input type="password" name="password" required>

        <button type="submit">دخول</button>
    </form>
</div>
<script type="module" src="prism/prism.js"></script>

</body>
</html>
