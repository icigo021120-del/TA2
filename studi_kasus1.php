<?php
$N = isset($_GET['n']) ? (int)$_GET['n'] : 0;

if ($N < 2) {
    echo "Masukkan nilai N melalui URL, contoh: ?n=18";
    exit;
}

function isPrime($n) {
    if ($n < 2) return false;
    if ($n === 2) return true;
    if ($n % 2 === 0) return false;
    for ($i = 3; $i * $i <= $n; $i += 2)
        if ($n % $i === 0) return false;
    return true;
}

function countDivisors($n) {
    $count = 0;
    for ($i = 1; $i * $i <= $n; $i++) {
        if ($n % $i === 0) {
            $count++;
            if ($i !== intdiv($n, $i)) $count++;
        }
    }
    return $count;
}

// ✅ Loop hanya sampai √N, jauh lebih cepat!
function getPrimeFactors($n) {
    $factors = [];
    for ($p = 2; $p * $p <= $n; $p++) {
        if ($n % $p === 0 && isPrime($p))
            $factors[] = $p;
    }
    // Jangan lupa: jika N sendiri adalah prima, tambahkan N
    if (isPrime($n))
        $factors[] = $n;
    return $factors;
}

$primes    = getPrimeFactors($N);
$bestP     = -1;
$bestCount = -1;

foreach ($primes as $p) {
    $totalTelur = $N * $p;
    $divCount   = countDivisors($totalTelur);
    if ($divCount > $bestCount || ($divCount === $bestCount && $p < $bestP)) {
        $bestCount = $divCount;
        $bestP     = $p;
    }
}

echo $bestP;
?>