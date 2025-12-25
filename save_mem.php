<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $id = $_POST['mem_id'];
    $name = $_POST['mem_name'];
    $user = $_POST['mem_username'];
    $pass = $_POST['mem_password'];
    $mail = $_POST['mem_email'];

    $sql = "UPDATE member SET mem_name=?, mem_username=?, mem_password=?, mem_email=? WHERE mem_id=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $user, $pass, $mail, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('แก้ไขข้อมูลสำเร็จ'); window.location.href='showMem.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($con);
?>