<h2>Kiểm tra số nguyên tố</h2>
<form method="POST" action="">
    <label for="number">Nhập số:</label>
    <input type="number" name="number" id="number" required>
    <button type="submit">Kiểm tra</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $number = $_POST['number'];
    $result = kiemTraNguyenTo($number) ? "Nguyên tố" : "Không nguyên tố";
    echo "<p>Số $number là: $result</p>";
}
?>
<br>
