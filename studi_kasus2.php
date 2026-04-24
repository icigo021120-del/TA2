<?php
$n = isset($_GET['n']) ? (int)$_GET['n'] : 0;

if (!isset($_GET['n'])) {
    echo "Masukkan nilai melalui URL, contoh: ?n=255";
    exit;
}

function toHex($n) {
    if ($n === 0) return "0";

    $hexChars = "0123456789ABCDEF";
    $result   = "";
    $negative = $n < 0;
    $n        = abs($n);

    while ($n > 0) {
        $result = $hexChars[$n % 16] . $result;
        $n      = intdiv($n, 16);
    }

    return ($negative ? "-" : "") . $result;
}

echo toHex($n);
?>