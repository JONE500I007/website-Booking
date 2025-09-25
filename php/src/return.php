<?php
require_once "databases.php";

if (isset($_POST["return"])) {
    $borrow_id = $_POST["borrow_id"];
    $date = date("Y-m-d");
    $sql = "UPDATE borrowings SET status='คืนแล้ว', return_date='$date' WHERE borrow_id='$borrow_id'";
    if (!mysqli_query($conn, $sql)) {
        echo "Error update borrowings: " . mysqli_error($conn);
    }
    $books = mysqli_query($conn, "SELECT book_id FROM borrowing_details WHERE borrow_id='$borrow_id'");
    while ($bk = mysqli_fetch_assoc($books)) {
        $sql = "UPDATE books SET status='available' WHERE book_id='" . $bk['book_id'] . "'";
        if (!mysqli_query($conn, $sql)) {
            echo "Error update books: " . mysqli_error($conn);
        }
    }
}

if (isset($_GET["delete"])) {
    $delete_id = $_GET["delete"];
    $books = mysqli_query($conn, "SELECT book_id FROM borrowing_details WHERE borrow_id='$delete_id'");
    while ($bk = mysqli_fetch_assoc($books)) {
        mysqli_query($conn, "UPDATE books SET status='available' WHERE book_id='" . $bk['book_id'] . "'");
    }
    mysqli_query($conn, "DELETE FROM borrowing_details WHERE borrow_id='$delete_id'");

    mysqli_query($conn, "DELETE FROM borrowings WHERE borrow_id='$delete_id'");
}
$borrows = mysqli_query($conn, "SELECT br.borrow_id, m.name, bk.title, br.borrow_date
                        FROM borrowings br
                        JOIN members m ON br.member_id=m.member_id
                        JOIN borrowing_details bd ON br.borrow_id=bd.borrow_id
                        JOIN books bk ON bd.book_id=bk.book_id
                        WHERE br.status='กำลังยืม'");

$result = mysqli_query($conn, "SELECT br.borrow_id, m.name, bk.title, br.borrow_date, br.return_date, br.status
                        FROM borrowings br
                        JOIN members m ON br.member_id=m.member_id
                        JOIN borrowing_details bd ON br.borrow_id=bd.borrow_id
                        JOIN books bk ON bd.book_id=bk.book_id
                        ORDER BY br.borrow_date DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>บันทึกการคืน</title>
    <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>
<div class="container">
    <h2>📦 บันทึกการคืนหนังสือ</h2>
    <p><a href="index.php" class="btn-outline">⬅️ ย้อนกลับไปหน้าแรก</a></p>

    <div class="grid-2">
        <div class="card">
            <h3>↩️ คืนหนังสือ</h3>
            <form method="post" class="form-vertical">
                <label>เลือกรายการที่ยังไม่คืน:</label>
                <select name="borrow_id" required>
                    <?php while ($b = mysqli_fetch_assoc($borrows)): ?>
                        <option value="<?= $b["borrow_id"] ?>">
                            <?= $b["borrow_id"] ?> - <?= $b["name"] ?> - <?= $b["title"] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" name="return" class="btn-primary">คืนหนังสือ</button>
            </form>
        </div>

        <div class="card">
            <h3>📑 ประวัติการคืน</h3>
            <table>
                <tr><th>รหัสยืม</th><th>สมาชิก</th><th>หนังสือ</th><th>วันที่ยืม</th><th>วันที่คืน</th><th>สถานะ</th><th>จัดการ</th></tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row["borrow_id"] ?></td>
                    <td><?= $row["name"] ?></td>
                    <td><?= $row["title"] ?></td>
                    <td><?= $row["borrow_date"] ?></td>
                    <td><?= $row["return_date"] ?></td>
                    <td>
                        <?php 
                            if ($row["status"] == 'กำลังยืม' && strtotime($row["return_date"]) < time()) {
                                echo "<span style='color:red;font-weight:bold;'>เกินกำหนด</span>";
                            } else {
                                echo $row["status"];
                            }
                        ?>
                    </td>
                    <td>
                        <a href="?delete=<?= $row["borrow_id"] ?>" class="btn-danger"
                        onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบประวัติการคืนนี้?');">ลบ</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>
</div>
</body>
</html>