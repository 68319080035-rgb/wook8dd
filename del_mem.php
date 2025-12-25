<?php
include 'connect.php';
$id = $_GET['id'];

$sql = "DELETE FROM member WHERE mem_id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('ลบข้อมูลเรียบร้อย'); window.location.href='showMem.php';</script>";
}
mysqli_stmt_close($stmt);
mysqli_close($con);
?>