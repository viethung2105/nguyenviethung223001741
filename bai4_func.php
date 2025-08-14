<?php
function maxArr($arr) {
    return max($arr);
}

function minArr($arr) {
    return min($arr);
}

function tongArr($arr) {
    return array_sum($arr);
}

function tonTai($arr, $x) {
    return in_array($x, $arr);
}

function sapXepArr(&$arr) {
    sort($arr);
}
?>