<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="prism/prism.css">

    <title>موقع الوظائف</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<div class="prism-container"></div>

<div class="container">
    <h1>موقع البحث عن عمل</h1>

    <table>
        <tr>
            <th>رقم الوظيفة</th>
            <th>الوظيفة</th>
            <th>الشركة</th>
            <th>الشواغر</th>
        </tr>

        <?php
        $res = $conn->query("SELECT * FROM jobs");
        while ($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['job_id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['company']); ?></td>
            <td><?php echo $row['vacancies']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script type="module" src="prism/prism.js"></script>
</body>
</html>
