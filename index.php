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

/* 4. Своя функция array_map(fn, array). */
function myArrayMap($fn, $array) {
    $result = [];

    if (!is_callable($fn) || !is_array($array)) {
        return $result;
    }

    foreach ($array as $item) {
        $result[] = $fn($item);
    }

    return $result;
}

$squareFn = fn($x) => (float)$x * (float)$x;
$mapped = myArrayMap($squareFn, [1, 2, 3, 4]);

echo "<h2>4 задание</h2>";
echo "<pre>";
print_r($mapped);
echo "</pre><br>";

/* 5. Проверка длины пароля. */
$password = "qwerty12";
$length = strlen($password);

echo "<h2>5 задание</h2>";
if ($length > 5 && $length < 10) {
    echo "Пароль подходит<br><br>";
} else {
    echo "Нужно придумать другой пароль<br><br>";
}

/* 6. Проверка, начинается ли строка с http:// или https:// */
$url = "https://buravkov.com";

echo "<h2>6 задание</h2>";
if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
    echo "да<br><br>";
} else {
    echo "нет<br><br>";
}

/* 7. Проверка, заканчивается ли строка на .png или .jpg */
$fileName = "photo.jpg";
$end = substr($fileName, -4);

echo "<h2>7 задание</h2>";
if ($end === ".png" || $end === ".jpg") {
    echo "да<br><br>";
} else {
    echo "нет<br><br>";
}

/* 8. Замена точек на дефисы. */
$date = "16.04.2021";
$newDate = str_replace(".", "-", $date);

echo "<h2>8 задание</h2>";
echo $newDate . "<br><br>";

/* 9. Разбиение строки на массив с помощью explode. */
$string = "html css php";
$arrayWords = explode(" ", $string);

echo "<h2>9 задание</h2>";
echo "<pre>";
print_r($arrayWords);
echo "</pre><br>";

/* 10. Создание строки из массива с помощью implode. */
$languages = ['html', 'css', 'php'];
$line = implode(", ", $languages);

echo "<h2>10 задание</h2>";
echo $line . "<br>";
?>
