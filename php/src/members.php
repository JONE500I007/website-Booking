<?php
require_once "databases.php";

if (isset($_POST["add"])) {
    $id = $_POST["member_id"];
    $name = $_POST["name"];
    $sql = "INSERT INTO members (member_id, name) VALUES ('$id', '$name')";
    if (!mysqli_query($conn, $sql)) {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_GET["delete"])) {
    $delete_id = $_GET["delete"];
    $sql = "DELETE FROM members WHERE member_id='$delete_id'";
    if (!mysqli_query($conn, $sql)) {
        echo "Error delete: " . mysqli_error($conn);
    }
}
$result = mysqli_query($conn, "SELECT * FROM members");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสมาชิก</title>
    <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>
<div class="container">
    <h2>📋 จัดการสมาชิก</h2>
    <p><a href="index.php" class="btn-outline">⬅️ ย้อนกลับไปหน้าแรก</a></p>

    <div class="card">
        <h3>➕ เพิ่มสมาชิกใหม่</h3>
        <form method="post" class="form-inline">
            <input type="text" name="member_id" placeholder="รหัสสมาชิก" required>
            <input type="text" name="name" placeholder="ชื่อสมาชิก" required>
            <button type="submit" name="add" class="btn-primary">เพิ่ม</button>
        </form>
    </div>
    <div class="card">
        <h3>📑 รายชื่อสมาชิก</h3>
        <table>
            <tr><th>รหัสสมาชิก</th><th>ชื่อ</th><th>จัดการ</th></tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row["member_id"] ?></td>
                <td><?= $row["name"] ?></td>
                <td>
                    <a href="?delete=<?= $row["member_id"] ?>" class="btn-danger"
                       onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสมาชิกนี้?');">ลบ</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>