<?php
echo "<h1>Лабораторное занятие 7 — buravkov</h1><hr>";

/* 1. Дано два числа. Найдите сумму 40% от первого числа и 84% от второго числа. */
$first = 150;
$second = 200;
$result1 = $first * 0.4 + $second * 0.84;
echo "<h2>1 задание</h2>";
echo "40% от $first и 84% от $second = $result1<br><br>";

/* 2. Дано число. Если оно больше 10, то увеличьте его на 100, иначе уменьшите на 30. */
$num2 = 8;
if ($num2 > 10) {
    $num2 += 100;
} else {
    $num2 -= 30;
}
echo "<h2>2 задание</h2>";
echo "Результат: $num2<br><br>";

/* 3. Дано натуральное число. Если оно четное, то уменьшите его в 2 раза, иначе увеличьте в 3 раза. */
$num3 = 7;
if ($num3 % 2 == 0) {
    $result3 = $num3 / 2;
} else {
    $result3 = $num3 * 3;
}
echo "<h2>3 задание</h2>";
echo "Результат: $result3<br><br>";

/* 4. В переменной $min лежит число от 0 до 59. Определите четверть часа. */
$min = 37;
echo "<h2>4 задание</h2>";
if ($min >= 0 && $min <= 14) {
    echo "$min — первая четверть часа<br><br>";
} elseif ($min >= 15 && $min <= 29) {
    echo "$min — вторая четверть часа<br><br>";
} elseif ($min >= 30 && $min <= 44) {
    echo "$min — третья четверть часа<br><br>";
} elseif ($min >= 45 && $min <= 59) {
    echo "$min — четвертая четверть часа<br><br>";
} else {
    echo "Некорректное значение<br><br>";
}

/* 5. В переменной $month лежит число от 1 до 12. Определите пору года. */
$month = 10;
echo "<h2>5 задание</h2>";
if ($month == 12 || $month == 1 || $month == 2) {
    echo "Зима<br><br>";
} elseif ($month >= 3 && $month <= 5) {
    echo "Весна<br><br>";
} elseif ($month >= 6 && $month <= 8) {
    echo "Лето<br><br>";
} elseif ($month >= 9 && $month <= 11) {
    echo "Осень<br><br>";
} else {
    echo "Некорректный месяц<br><br>";
}

/* 6. Если $a равна 0 или 2, прибавьте 7, иначе поделите на 10. Проверка для 5, 0, -3, 2. */
echo "<h2>6 задание</h2>";
$values = [5, 0, -3, 2];

foreach ($values as $a) {
    $result6 = $a;
    if ($result6 == 0 || $result6 == 2) {
        $result6 += 7;
    } else {
        $result6 /= 10;
    }
    echo "a = $a, результат = $result6<br>";
}
echo "<br>";

/* 7. Перевод секунд в дни, часы, минуты и секунды. */
$totalSeconds = 98765;
$days = intdiv($totalSeconds, 86400);
$remaining = $totalSeconds % 86400;
$hours = intdiv($remaining, 3600);
$remaining = $remaining % 3600;
$minutes = intdiv($remaining, 60);
$seconds = $remaining % 60;

echo "<h2>7 задание</h2>";
echo "$totalSeconds секунд = $days дн. $hours ч. $minutes мин. $seconds сек.<br><br>";

/* 8. Если число не меньше 50, вывести квадрат; если больше 10 и меньше 30, вывести 0; иначе Ошибка. */
$num8 = 25;
echo "<h2>8 задание</h2>";
if ($num8 >= 50) {
    echo "Квадрат: " . ($num8 * $num8) . "<br><br>";
} elseif ($num8 > 10 && $num8 < 30) {
    echo "0<br><br>";
} else {
    echo "Ошибка<br><br>";
}

/* 9. Функция, которая возвращает квадрат числа. */
function squareNumber($n) {
    return $n * $n;
}
echo "<h2>9 задание</h2>";
echo "Квадрат числа 6: " . squareNumber(6) . "<br><br>";

/* 10. Функция, которая возвращает сумму двух чисел. */
function sumNumbers($a, $b) {
    return $a + $b;
}
echo "<h2>10 задание</h2>";
echo "Сумма 12 и 8: " . sumNumbers(12, 8) . "<br><br>";

/* 11. Функция, которая отнимает от первого числа второе и делит на третье. */
function calcExpression($a, $b, $c) {
    if ($c == 0) {
        return "На ноль делить нельзя";
    }
    return ($a - $b) / $c;
}
echo "<h2>11 задание</h2>";
echo "Результат: " . calcExpression(20, 5, 3) . "<br><br>";

/* 12. Функция, которая принимает число от 1 до 7 и возвращает день недели на русском языке. */
function getDayOfWeek($day) {
    switch ($day) {
        case 1: return "Понедельник";
        case 2: return "Вторник";
        case 3: return "Среда";
        case 4: return "Четверг";
        case 5: return "Пятница";
        case 6: return "Суббота";
        case 7: return "Воскресенье";
        default: return "Некорректное число";
    }
}
echo "<h2>12 задание</h2>";
echo "День недели для числа 4: " . getDayOfWeek(4) . "<br>";
?>
