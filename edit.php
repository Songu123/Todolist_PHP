<?php
include 'config.php';

$id = $_GET['id'];
$sql = "SELECT * FROM tasks WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Nhiệm Vụ</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 400px; margin: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sửa Nhiệm Vụ</h2>
        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="text" name="task" value="<?php echo $row['task']; ?>" required>
            <input type="submit" value="Cập Nhật">
        </form>
        <a href="index.php">Quay lại</a>
    </div>
</body>
</html>
<?php $conn->close(); ?>