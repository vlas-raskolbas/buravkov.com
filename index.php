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

/* 3. Проверить, что в массиве есть элемент со значением 3 */
$arr3 = [1, 2, 3, 4, 5];
$key3 = array_search(3, $arr3, true);

echo "<h2>3 задание</h2>";
if ($key3 !== false) {
    echo "Элемент 3 есть в массиве<br><br>";
} else {
    echo "Элемента 3 нет в массиве<br><br>";
}

/* 4. Объединить два массива */
$arr4a = [1, 2, 3];
$arr4b = ['a', 'b', 'c'];
$result4 = array_merge($arr4a, $arr4b);

echo "<h2>4 задание</h2>";
echo "<pre>";
print_r($result4);
echo "</pre><br>";

/* 5. array_slice: получить массив 2, 3, 4 */
$arr5 = [1, 2, 3, 4, 5];
$result5 = array_slice($arr5, 1, 3);

echo "<h2>5 задание</h2>";
echo "<pre>";
print_r($result5);
echo "</pre><br>";

/* 6. Получить отдельно ключи и значения */
$arr6 = ['a' => 1, 'b' => 2, 'c' => 3];
$keys = array_keys($arr6);
$values = array_values($arr6);

echo "<h2>6 задание</h2>";
echo "Ключи:<br>";
echo "<pre>";
print_r($keys);
echo "</pre>";
echo "Значения:<br>";
echo "<pre>";
print_r($values);
echo "</pre><br>";

/* 7. array_combine: сделать массив a=>1, b=>2, c=>3 */
$arr7keys = ['a', 'b', 'c'];
$arr7values = [1, 2, 3];
$result7 = array_combine($arr7keys, $arr7values);

echo "<h2>7 задание</h2>";
echo "<pre>";
print_r($result7);
echo "</pre><br>";

/* 8. Найти позицию первого элемента '-' */
$arr8 = ['a', '-', 'b', '-', 'c', '-', 'd'];
$position8 = array_search('-', $arr8, true);

echo "<h2>8 задание</h2>";
echo "Позиция первого '-': $position8<br><br>";

/* 9. Различные типы сортировок */
$arr9 = ['3' => 'a', '1' => 'c', '2' => 'e', '4' => 'b'];

$asortArr = $arr9;
asort($asortArr);

$ksortArr = $arr9;
ksort($ksortArr);

$arsortArr = $arr9;
arsort($arsortArr);

echo "<h2>9 задание</h2>";
echo "Исходный массив:<br><pre>";
print_r($arr9);
echo "</pre>";

echo "Сортировка asort:<br><pre>";
print_r($asortArr);
echo "</pre>";

echo "Сортировка ksort:<br><pre>";
print_r($ksortArr);
echo "</pre>";

echo "Сортировка arsort:<br><pre>";
print_r($arsortArr);
echo "</pre><br>";

/* 10. Найти сумму цифр строки без цикла */
$str10 = '1234567890';
$arr10 = str_split($str10);
$arr10 = array_map('intval', $arr10);
$sum10 = array_sum($arr10);

echo "<h2>10 задание</h2>";
echo "Сумма цифр: $sum10<br><br>";

/* 11. Заполнить массив 10-ю буквами x */
$result11 = array_fill(0, 10, 'x');

echo "<h2>11 задание</h2>";
echo "<pre>";
print_r($result11);
echo "</pre><br>";

/* 12. Найти общие элементы двух массивов */
$arr12a = [1, 2, 3, 4, 5];
$arr12b = [3, 4, 5, 6, 7];
$result12 = array_intersect($arr12a, $arr12b);

echo "<h2>12 задание</h2>";
echo "<pre>";
print_r($result12);
echo "</pre><br>";
?>
