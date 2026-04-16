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
?>
