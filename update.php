<?php
include 'config.php';

if (isset($_GET['id']) && isset($_GET['completed'])) {
    // Cập nhật trạng thái hoàn thành
    $id = $_GET['id'];
    $completed = $_GET['completed'];
    $sql = "UPDATE tasks SET completed=$completed WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Cập nhật nhiệm vụ
    $id = $_POST['id'];
    $task = trim($_POST['task']);
    
    if (!empty($task)) {
        $sql = "UPDATE tasks SET task='$task' WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
        } else {
            echo "Lỗi: " . $conn->error;
        }
    }
}
$conn->close();
?>