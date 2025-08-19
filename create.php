<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task = trim($_POST['task']);
    
    if (!empty($task)) {
        $sql = "INSERT INTO tasks (task) VALUES ('$task')";
        if ($conn->query($sql) === TRUE) {
            header("Location: index.php");
        } else {
            echo "Lỗi: " . $conn->error;
        }
    }
}
$conn->close();
?>