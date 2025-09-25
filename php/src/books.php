<?php
require_once "databases.php";

if (isset($_POST["add"])) {
    $id = $_POST["book_id"];
    $title = $_POST["title"];

    $sql = "INSERT INTO books (book_id, title) VALUES ('$id', '$title')";
    if (!mysqli_query($conn, $sql)) {
        echo "Error: " . mysqli_error($conn);
    }
}
if (isset($_GET["delete"])) {
    $delete_id = $_GET["delete"];
    $sql = "DELETE FROM books WHERE book_id='$delete_id'";
    if (!mysqli_query($conn, $sql)) {
        echo "Error delete: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM books");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการหนังสือ</title>
    <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>
<div class="container">
    <h2>📚 จัดการหนังสือ</h2>
    <p><a href="index.php" class="btn-outline">⬅️ ย้อนกลับไปหน้าแรก</a></p>

    <div class="card">
        <h3>➕ เพิ่มหนังสือใหม่</h3>
        <form method="post" class="form-inline">
            <input type="text" name="book_id" placeholder="รหัสหนังสือ" required>
            <input type="text" name="title" placeholder="ชื่อเรื่อง" required>
            <button type="submit" name="add" class="btn-primary">เพิ่ม</button>
        </form>
    </div>

    <div class="card">
        <h3>📑 รายการหนังสือ</h3>
        <table>
            <tr><th>รหัสหนังสือ</th><th>ชื่อเรื่อง</th><th>สถานะ</th><th>จัดการ</th></tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row["book_id"] ?></td>
                <td><?= $row["title"] ?></td>
                <td><?= $row["status"] ?></td>
                <td>
                    <a href="?delete=<?= $row["book_id"] ?>" class="btn-danger"
                       onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบหนังสือเล่มนี้?');">ลบ</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>