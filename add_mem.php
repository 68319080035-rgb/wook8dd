<?php
include 'connect.php';

if (isset($_POST['mem_name'])) {
    $name = $_POST['mem_name'];
    $user = $_POST['mem_username'];
    $pass = $_POST['mem_password'];
    $mail = $_POST['mem_email'];

    $sql = "INSERT INTO member (mem_name, mem_username, mem_password, mem_email) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $name, $user, $pass, $mail);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('บันทึกข้อมูลสำเร็จ'); window.location.href='showMem.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($con);
?>