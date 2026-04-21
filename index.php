<?php
echo "<h1>Лабораторное занятие 9 — buravkov</h1><hr>";

/* 1. array_map: сделать массив A, B, C, D, E */
$arr1 = ['a', 'b', 'c', 'd', 'e'];
$result1 = array_map('strtoupper', $arr1);

echo "<h2>1 задание</h2>";
echo "<pre>";
print_r($result1);
echo "</pre><br>";
?>
