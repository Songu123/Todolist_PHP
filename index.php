<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Todo List PHP CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        form { margin-bottom: 20px; }
        input[type="text"] { width: 70%; padding: 8px; }
        input[type="submit"] { padding: 8px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .completed { text-decoration: line-through; color: gray; }
        .actions a { margin-right: 10px; color: #007bff; text-decoration: none; }
        .delete { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Todo List</h2>
        
        <!-- Form thêm nhiệm vụ -->
        <form action="create.php" method="post">
            <input type="text" name="task" placeholder="Nhập nhiệm vụ mới" required>
            <input type="submit" value="Thêm">
        </form>
        
        <!-- Danh sách nhiệm vụ -->
        <table>
            <tr>
                <th>Nhiệm vụ</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
            <?php
            include 'config.php';
            $sql = "SELECT * FROM tasks ORDER BY id DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $completed = $row['completed'] ? 'Đã hoàn thành' : 'Chưa hoàn thành';
                    $class = $row['completed'] ? 'class="completed"' : '';
                    echo "<tr>
                            <td $class>" . $row['task'] . "</td>
                            <td>$completed</td>
                            <td class='actions'>
                                <a href='edit.php?id=" . $row['id'] . "'>Sửa</a>
                                <a href='update.php?id=" . $row['id'] . "&completed=" . ($row['completed'] ? 0 : 1) . "'>" . ($row['completed'] ? 'Bỏ hoàn thành' : 'Hoàn thành') . "</a>
                                <a href='delete.php?id=" . $row['id'] . "' class='delete' onclick='return confirm(\"Bạn chắc chắn muốn xóa?\")'>Xóa</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Chưa có nhiệm vụ nào.</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>