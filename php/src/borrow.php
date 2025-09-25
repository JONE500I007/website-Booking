<?php
require_once "databases.php";

$error = "";

if (isset($_POST['borrow'])) {
    $borrow_id = "B" . rand(100, 999);
    $member_id = $_POST["member_id"];
    $book_id = $_POST["book_id"];
    $date = date("Y-m-d");
    $due_date = date("Y-m-d", strtotime("+7 days"));

    $check = mysqli_query($conn, "SELECT COUNT(*) AS total 
                                  FROM borrowings br
                                  JOIN borrowing_details bd ON br.borrow_id=bd.borrow_id
                                  WHERE br.member_id='$member_id' AND br.status='กำลังยืม'");
    $row = mysqli_fetch_assoc($check);

    if ($row["total"] >= 5) {
        $error = "❌ ไม่สามารถยืมได้: สมาชิกนี้ยืมครบ 5 เล่มแล้ว";
    } else {
        $sql = "INSERT INTO borrowings (borrow_id, member_id, borrow_date, status, return_date)
                VALUES ('$borrow_id', '$member_id', '$date', 'กำลังยืม', '$due_date')";
        if (!mysqli_query($conn, $sql)) {
            $error = "Error borrowings: " . mysqli_error($conn);
        }
        $sql = "INSERT INTO borrowing_details (borrow_id, book_id) VALUES ('$borrow_id', '$book_id')";
        if (!mysqli_query($conn, $sql)) {
            $error = "Error borrowing_details: " . mysqli_error($conn);
        }

        $sql = "UPDATE books SET status='borrowed' WHERE book_id='$book_id'";
        mysqli_query($conn, $sql);
    }
}

if (isset($_GET["delete"])) {
    $delete_id = $_GET["delete"];
    $books = mysqli_query($conn, "SELECT book_id FROM borrowing_details WHERE borrow_id='$delete_id'");
    while ($bk = mysqli_fetch_assoc($books)) {
        mysqli_query($conn, "UPDATE books SET status='available' WHERE book_id='".$bk['book_id']."'");
    }
    mysqli_query($conn, "DELETE FROM borrowing_details WHERE borrow_id='$delete_id'");

    mysqli_query($conn, "DELETE FROM borrowings WHERE borrow_id='$delete_id'");
}

$members = mysqli_query($conn, "SELECT * FROM members");

$books = mysqli_query($conn, "SELECT * FROM books WHERE status='available'");

$result = mysqli_query($conn, "SELECT br.borrow_id, m.name, bk.title, br.borrow_date, br.status
                        FROM borrowings br
                        JOIN members m ON br.member_id=m.member_id
                        JOIN borrowing_details b ON br.borrow_id=b.borrow_id
                        JOIN books bk ON b.book_id=bk.book_id
                        ORDER BY br.borrow_date DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>บันทึกการยืม</title>
    <link rel="stylesheet" href="style.css?v=1.2">
</head>
<body>
<div class="container">
    <h2>📖 บันทึกการยืมหนังสือ</h2>
    <p><a href="index.php" class="btn-outline">⬅️ ย้อนกลับไปหน้าแรก</a></p>

    <?php if ($error): ?>
        <div class="alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="grid-2">
        <div class="card">
            <h3>➕ เพิ่มการยืม</h3>
            <form method="post" class="form-vertical">
                <label>สมาชิก:</label>
                <select name="member_id" required>
                    <?php while($m = mysqli_fetch_assoc($members)): ?>
                        <option value="<?= $m['member_id'] ?>"><?= $m['name'] ?></option>
                    <?php endwhile; ?>
                </select>

                <label>หนังสือ:</label>
                <select name="book_id" required>
                    <?php while($b = mysqli_fetch_assoc($books)): ?>
                        <option value="<?= $b['book_id'] ?>"><?= $b['title'] ?></option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" name="borrow" class="btn-primary">ยืม</button>
            </form>
        </div>

        <div class="card">
            <h3>📑 ประวัติการยืม</h3>
            <table>
                <tr><th>รหัสยืม</th><th>สมาชิก</th><th>หนังสือ</th><th>วันที่ยืม</th><th>สถานะ</th><th>จัดการ</th></tr>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row["borrow_id"] ?></td>
                    <td><?= $row["name"] ?></td>
                    <td><?= $row["title"] ?></td>
                    <td><?= $row["borrow_date"] ?></td>
                    <td><?= $row["status"] ?></td>
                    <td>
                        <a href="?delete=<?= $row["borrow_id"] ?>" class="btn-danger"
                           onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการยืมนี้?');">ลบ</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>