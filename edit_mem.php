<?php
include 'connect.php';
$id = $_GET['id'];
$sql = "SELECT * FROM member WHERE mem_id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_array($result);
?>
<form action="save_mem.php" method="POST">
    <input type="hidden" name="mem_id" value="<?php echo $row['mem_id']; ?>">
    <input type="text" name="mem_name" value="<?php echo htmlspecialchars($row['mem_name']); ?>" required>
    <input type="submit" name="submit" value="บันทึกการแก้ไข">
</form>