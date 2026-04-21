<?php
echo "<h1>Лабораторное занятие 9 — buravkov</h1><hr>";

/* 1. array_map: сделать массив A, B, C, D, E */
$arr1 = ['a', 'b', 'c', 'd', 'e'];
$result1 = array_map('strtoupper', $arr1);

echo "<h2>1 задание</h2>";
echo "<pre>";
print_r($result1);
echo "</pre><br>";

/* 2. С помощью count вывести последний элемент массива */
$arr2 = ['html', 'css', 'php', 'js'];
$lastElement = $arr2[count($arr2) - 1];

echo "<h2>2 задание</h2>";
echo "Последний элемент: $lastElement<br><br>";
?>
