<?php
include 'db.php';

if (!isset($_SESSION['subscriber_id'])) {
    header("Location: login.php");
    exit;
}

$subscriber_id = $_SESSION['subscriber_id'];

$stmt = $conn->prepare("
    SELECT a.application_date, j.job_id, j.title, j.company
    FROM applications a
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.subscriber_id = ?
");
$stmt->bind_param("i", $subscriber_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="prism/prism.css">

    <title>طلباتي</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="prism-container"></div>

<div class="container">
    <h2>الوظائف التي تقدّمت لها</h2>

    <table>
        <tr>
            <th>الوظيفة</th>
            <th>الشركة</th>
            <th>التاريخ</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['company']; ?></td>
            <td><?php echo $row['application_date']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script type="module" src="prism/prism.js"></script>

</body>
</html>
