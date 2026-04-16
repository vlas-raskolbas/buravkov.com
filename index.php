<?php
echo "<h1>Лабораторное занятие 8 — buravkov</h1><hr>";

/* 1. Функция mul(a, b), которая перемножает два числа. */
function mul($a, $b) {
    $a = (float)$a;
    $b = (float)$b;
    return $a * $b;
}

echo "<h2>1 задание</h2>";
echo "mul(6, 7) = " . mul(6, 7) . "<br><br>";

/* 2. Два варианта функции m(): обычный и через use. */
function mDirect($a, $b) {
    return mul($a, $b);
}

$mUse = function($a, $b) {
    $a = (float)$a;
    $b = (float)$b;

    $runMul = function() use ($a, $b) {
        return mul($a, $b);
    };

    return $runMul();
};

echo "<h2>2 задание</h2>";
echo "mDirect(3, 5) = " . mDirect(3, 5) . "<br>";
echo "mUse(4, 8) = " . $mUse(4, 8) . "<br><br>";
?>
