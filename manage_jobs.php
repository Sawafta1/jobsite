<?php
include 'db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];
    $vac = $_POST['vacancies'];

    $stmt = $conn->prepare("UPDATE jobs SET vacancies = ? WHERE job_id = ?");
    $stmt->bind_param("ii", $vac, $job_id);
    if ($stmt->execute()) $msg = "تم التعديل بنجاح!";
    else $msg = "خطأ في التحديث!";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة الشواغر</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="prism/prism.css">

</head>
<body>

<?php include 'navbar.php'; ?>
<div class="prism-container"></div>

<div class="container">
    <h2>إدارة الشواغر</h2>
    <p class="msg"><?php echo $msg; ?></p>

    <table>
        <tr>
            <th>ID</th>
            <th>الوظيفة</th>
            <th>الشركة</th>
            <th>الشواغر</th>
            <th>تعديل</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM jobs");
        while ($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['job_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['company']; ?></td>
            <td><?php echo $row['vacancies']; ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                    <input type="number" min="0" name="vacancies" value="<?php echo $row['vacancies']; ?>">
                    <button type="submit">حفظ</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script type="module" src="prism/prism.js"></script>

</body>
</html>
