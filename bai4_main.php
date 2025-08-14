<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài 4 - Xử lý mảng</title>
    <link rel="stylesheet" href="style.css"> <!-- Liên kết đến file CSS -->
</head>
<body>
<div class="container">
    <h2>Array Functions</h2>
    <form method="POST">
        <label for="array">Nhập mảng (cách nhau bởi dấu phẩy):</label>
        <input type="text" name="array" id="array" placeholder="Nhập mảng số" required>
        <label for="x">Số cần kiểm tra:</label>
        <input type="number" name="x" id="x" placeholder="Số cần kiểm tra" required>
        <button type="submit">Xử lý</button>
    </form>
    <br>
    <a href="index.php" class="back-home">Về trang chủ</a>
    <br><br>
    <?php
    require "bai4_func.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $arrayInput = $_POST['array'];
        $x = $_POST['x'];

        // Chuyển chuỗi mảng thành mảng số
        $arr = array_map('intval', explode(',', $arrayInput));

        echo "<table>";
        echo "<tr><th>Kết quả</th><th>Giá trị</th></tr>";
        echo "<tr><td>Mảng ban đầu</td><td>" . implode(", ", $arr) . "</td></tr>";
        echo "<tr><td>Giá trị lớn nhất trong mảng</td><td>" . maxArr($arr) . "</td></tr>";
        echo "<tr><td>Giá trị nhỏ nhất trong mảng</td><td>" . minArr($arr) . "</td></tr>";
        echo "<tr><td>Tổng các phần tử trong mảng</td><td>" . tongArr($arr) . "</td></tr>";
        echo "<tr><td>Số $x có trong mảng</td><td>" . (tonTai($arr, $x) ? "Có" : "Không") . "</td></tr>";

        sapXepArr($arr);
        echo "<tr><td>Mảng sau khi sắp xếp</td><td>" . implode(", ", $arr) . "</td></tr>";
        echo "</table>";
    }
    ?>
</div>
</body>
</html>
<style>
    /* Reset CSS */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    width: 90%;
    max-width: 600px;
    background: #fff;
    color: #333;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    text-align: center;
}

h2 {
    color: #333;
    margin-bottom: 20px;
    font-size: 28px;
    font-weight: bold;
}

form {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 20px;
}

label {
    font-weight: bold;
    text-align: left;
    color: #333;
}

input, button {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    width: 100%;
    font-size: 16px;
}

button {
    background-color: #007bff;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

button:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

a {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #2575fc;
    font-weight: bold;
    border: 2px solid #2575fc;
    padding: 12px 25px;
    border-radius: 25px;
    transition: all 0.3s ease;
}

a:hover {
    background: #2575fc;
    color: #fff;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

td, th {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: left;
    font-size: 16px;
}

th {
    background-color: #f1f1f1;
    font-weight: bold;
}