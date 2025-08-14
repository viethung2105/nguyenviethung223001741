<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài tập PHP</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="homepage-container">
        <h1>Bài Tập Lập Trình Web- Buổi 1</h1>
        <div class="menu">
            <a href="bai1.php" class="menu-item">Bài 1</a>
            <a href="bai2.php" class="menu-item">Bài 2</a>
            <a href="bai3_main.php" class="menu-item">Bài 3</a>
            <a href="bai4_main.php" class="menu-item">Bài 4</a>
        </div>
    </div>
</body>
</html>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.homepage-container {
    text-align: center;
    background: #fff;
    color: #333;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    width: 300px;
}

h1 {
    font-size: 24px;
    margin-bottom: 20px;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.menu-item {
    text-decoration: none;
    color: #2575fc;
    font-weight: bold;
    padding: 10px 20px;
    border: 2px solid #2575fc;
    border-radius: 25px;
    transition: all 0.3s ease;
}

.menu-item:hover {
    background: #2575fc;
    color: #fff;
}
</style>