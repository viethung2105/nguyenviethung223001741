<?php
// Hàm kiểm tra số nguyên tố
function kiemTraNguyenTo($n) {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) return false;
    }
    return true;
}

// Hàm kiểm tra số chẵn/lẻ
function kiemTraChanLe($n) {
    return ($n % 2 == 0) ? "Chẵn" : "Lẻ";
}

// Hàm thực hiện các phép tính cơ bản
function tinhToan($a, $b, $pheptinh) {
    switch ($pheptinh) {
        case 'cong':
            return $a + $b;
        case 'tru':
            return $a - $b;
        case 'nhan':
            return $a * $b;
        case 'chia':
            return $b != 0 ? $a / $b : "Không thể chia cho 0";
        default:
            return "Phép tính không hợp lệ";
    }
}
?>