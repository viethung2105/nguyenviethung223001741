<?php
require_once 'bai3_functions.php'; // Gọi file chứa các hàm bổ sung chỉ một lần
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            margin: 0;
            padding: 0;
        }
        h1 {
            color: #fff;
            margin-top: 20px;
        }
        .button-container {
            margin-top: 30px;
        }
        .button-container a {
            display: inline-block;
            margin: 10px;
            padding: 15px 30px;
            text-decoration: none;
            border: 2px solid #fff;
            border-radius: 25px;
            color: #fff;
            font-weight: bold;
            background-color: transparent;
            transition: background-color 0.3s, color 0.3s;
        }
        .button-container a:hover {
            background-color: #fff;
            color: #2575fc;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: #333;
        }
        .back-home {
            margin-top: 20px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            border: 2px solid #fff;
            padding: 10px 20px;
            border-radius: 25px;
            transition: background-color 0.3s, color 0.3s;
        }
        .back-home:hover {
            background-color: #fff;
            color: #2575fc;
        }
    </style>
</head>
<body>
    <h1>Bài 3</h1>
    <div class="button-container">
        <a href="?action=chanle">Kiểm tra chẵn lẻ</a>
        <a href="?action=nguyento">Kiểm tra số nguyên tố</a>
        <a href="?action=congtru">Cộng trừ nhân chia hai số</a>
    </div>
    <div class="container">
<?php
// Xử lý điều hướng dựa trên action
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    switch ($action) {
        case 'chanle':
            include 'chanle.php'; // Trang kiểm tra chẵn lẻ
            break;
        case 'nguyento':
            include 'nguyento.php'; // Trang kiểm tra số nguyên tố
            break;
        case 'congtru':
            include 'congtru.php'; // Trang cộng trừ nhân chia
            break;
        default:
            echo "<p>Chức năng không hợp lệ!</p>";
    }
} else {
    echo "<p>Chọn một chức năng để bắt đầu.</p>";
}
?>
    </div>
    <a href="index.php" class="back-home">Quay về trang chủ</a>
</body>
</html>