<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài 2 - Danh sách sách</title>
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
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
        }

        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
            background: #fff;
            color: #333;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .pagination {
            margin-top: 15px;
        }

        .pagination a {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 5px;
            border: 2px solid #fff;
            text-decoration: none;
            color: #fff;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .pagination a.active {
            background-color: #fff;
            color: #2575fc;
            border: 2px solid #2575fc;
        }

        .pagination a:hover {
            background-color: #fff;
            color: #2575fc;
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

<h2>Danh sách sách</h2>

<?php
// Tạo mảng 100 sách
$books = [];
for ($i = 1; $i <= 100; $i++) {
    $books[] = ["Tensach$i", "Noidung$i"];
}

// Cấu hình phân trang
$perPage = 10; // số dòng trên mỗi trang
$totalPages = ceil(count($books) / $perPage);
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Giới hạn trang hợp lệ
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

// Lấy dữ liệu trang hiện tại
$start = ($page - 1) * $perPage;
$currentBooks = array_slice($books, $start, $perPage);
?>

<!-- Bảng hiển thị -->
<table>
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
    </tr>
    <?php foreach ($currentBooks as $index => $book): ?>
        <tr>
            <td><?= $start + $index + 1 ?></td>
            <td><?= $book[0] ?></td>
            <td><?= $book[1] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- Nút phân trang -->
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">&#171; Trước</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>">Sau &#187;</a>
    <?php endif; ?>
</div>

<!-- Nút quay về trang chủ -->
<a href="index.php" class="back-home">Quay về trang chủ</a>

</body>
</html>