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

/* 3. Функция operation(m, n, o), где o — функция для математической операции. */
function operation($m, $n, $o) {
    $m = (float)$m;
    $n = (float)$n;

    if (is_callable($o)) {
        return $o($m, $n);
    }

    return "Передан не callable-аргумент";
}

$sumOperation = function($x, $y) {
    return $x + $y;
};

echo "<h2>3 задание</h2>";
echo "operation(10, 5, sum) = " . operation(10, 5, $sumOperation) . "<br>";
echo "operation(10, 5, mul) = " . operation(10, 5, 'mul') . "<br><br>";

?>
