<h2>Cộng trừ nhân chia hai số</h2>
<form method="POST" action="">
    <label for="a">Số 1:</label>
    <input type="number" name="a" id="a" required>
    <label for="b">Số 2:</label>
    <input type="number" name="b" id="b" required>
    <label for="pheptinh">Chọn phép tính:</label>
    <select name="pheptinh" id="pheptinh">
        <option value="cong">Cộng</option>
        <option value="tru">Trừ</option>
        <option value="nhan">Nhân</option>
        <option value="chia">Chia</option>
    </select>
    <button type="submit">Tính</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $pheptinh = $_POST['pheptinh'];
    $result = tinhToan($a, $b, $pheptinh);
    echo "<p>Kết quả: $result</p>";
}
?>
<br>
