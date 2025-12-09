<?php
include 'db.php';

if (!isset($_SESSION['subscriber_id'])) {
    header("Location: login.php");
    exit;
}

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];
    $subscriber_id = $_SESSION['subscriber_id'];
    $date = date('Y-m-d');

    $q = $conn->prepare("SELECT vacancies FROM jobs WHERE job_id = ?");
    $q->bind_param("i", $job_id);
    $q->execute();
    $data = $q->get_result()->fetch_assoc();

    if ($data['vacancies'] > 0) {
        $stmt = $conn->prepare("INSERT INTO applications (application_date, job_id, subscriber_id)
                               VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $date, $job_id, $subscriber_id);
        $stmt->execute();

        $conn->query("UPDATE jobs SET vacancies = vacancies - 1 WHERE job_id = $job_id");

        $msg = "تم إرسال طلبك بنجاح!";
    } else {
        $msg = "لا توجد شواغر لهذه الوظيفة.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="prism/prism.css">

    <title>التقدّم لوظيفة</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="prism-container"></div>

<div class="container">
    <h2>التقدّم لوظيفة</h2>
    <p class="msg"><?php echo $msg; ?></p>

    <form method="post">
        <label>اختر وظيفة</label>
        <select name="job_id" required>
            <option value="">-- اختر --</option>
            <?php
            $res = $conn->query("SELECT * FROM jobs");
            while ($row = $res->fetch_assoc()):
            ?>
            <option value="<?php echo $row['job_id']; ?>">
                <?php echo $row['title'] . " - " . $row['company']; ?>
            </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">إرسال</button>
    </form>
</div>
<script type="module" src="prism/prism.js"></script>

</body>
</html>
