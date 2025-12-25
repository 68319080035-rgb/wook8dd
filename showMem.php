<?php
include 'connect.php';
$sql = "SELECT * FROM member";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการสมาชิก</title>
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; padding: 30px; }
        .table-container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #007bff; color: white; padding: 12px; }
        td { padding: 12px; text-align: center; border: 1px solid #dee2e6; }
        .btn-add { background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="table-container">
    <h2>รายชื่อสมาชิกในระบบ</h2>
    <a href="formRegist.php" class="btn-add">+ เพิ่มสมาชิกใหม่</a>
    <table>
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>ชื่อ-นามสกุล</th>
                <th>ชื่อผู้ใช้</th>
                <th>อีเมล</th>
                <th>การจัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            while($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($row['mem_name']); ?></td>
                <td><?php echo htmlspecialchars($row['mem_username']); ?></td>
                <td><?php echo htmlspecialchars($row['mem_email']); ?></td>
                <td>
                    <a href="edit_mem.php?id=<?php echo $row['mem_id']; ?>">แก้ไข</a> | 
                    <a href="del_mem.php?id=<?php echo $row['mem_id']; ?>" onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
