<?php
date_default_timezone_set('Europe/Moscow');
error_reporting(E_ALL);
ini_set('display_errors', 1);

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

function printLine($text) {
    echo "<p>$text</p>";
}

$logFile = __DIR__ . '/log.txt';

/* Форма из задания 7 */
$date1 = $_POST['date1'] ?? '';
$date2 = $_POST['date2'] ?? '';
$compareResult = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $date1 !== '' && $date2 !== '') {
    $ts1 = strtotime($date1);
    $ts2 = strtotime($date2);

    if ($ts1 === false || $ts2 === false) {
        $compareResult = 'Одна из дат введена неверно.';
    } elseif ($ts1 > $ts2) {
        $compareResult = "Больше дата: $date1";
    } elseif ($ts2 > $ts1) {
        $compareResult = "Больше дата: $date2";
    } else {
        $compareResult = 'Даты равны.';
    }
}

echo '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛЗ12 — Исключения и даты</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .box {
            max-width: 980px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        h1, h2 {
            color: #333;
        }
        p {
            background: #f0f0f0;
            padding: 10px 12px;
            border-radius: 10px;
            line-height: 1.5;
        }
        form {
            margin-top: 20px;
            padding: 16px;
            background: #fafafa;
            border-radius: 14px;
        }
        label {
            display: block;
            margin: 10px 0 6px;
        }
        input, button {
            padding: 10px;
            font-size: 15px;
            border: 1px solid #aaa;
            border-radius: 8px;
            box-sizing: border-box;
        }
        input {
            width: 100%;
            max-width: 320px;
        }
        button {
            margin-top: 14px;
            cursor: pointer;
            background: #666;
            color: white;
            border: none;
        }
        button:hover {
            background: #4f4f4f;
        }
    </style>
</head>
<body>
<div class="box">';

echo "<h1>Лабораторное занятие 12 — buravkov</h1>";

/* ===================== ЧАСТЬ 1 ===================== */
echo "<h2>Часть 1. Обработка исключений</h2>";

/* 1. Обработчик ошибки открытия несуществующего файла */
try {
    $file = fopen(__DIR__ . '/no_file.txt', 'r');
    fclose($file);
} catch (Exception $ex) {
    printLine("1. Ошибка открытия файла: " . htmlspecialchars($ex->getMessage()));
}

/* 2. Обработчик деления на ноль с записью в log.txt */
try {
    $a = 10;
    $b = 0;

    if ($b == 0) {
        throw new Exception('Деление на ноль невозможно');
    }

    $result = $a / $b;
    printLine("2. Результат деления: $result");
} catch (Exception $ex) {
    $message = "2. Исключение: " . $ex->getMessage();

    try {
        file_put_contents(
            $logFile,
            date('Y-m-d H:i:s') . ' - ' . $ex->getMessage() . PHP_EOL,
            FILE_APPEND
        );
        printLine($message . ". Сообщение записано в log.txt");
    } catch (Exception $writeEx) {
        printLine($message . ". Но записать в log.txt не удалось: " . htmlspecialchars($writeEx->getMessage()));
    }
}
/* 3. Обработчик доступа к несуществующему элементу массива */
try {
    $countries = ['Spain' => 'Madrid', 'Russia' => 'Moscow'];

    if (!array_key_exists('Germany', $countries)) {
        throw new Exception('Ключ Germany отсутствует в массиве');
    }

    printLine("3. Столица Германии: " . $countries['Germany']);
} catch (Exception $ex) {
    printLine("3. Ошибка доступа к массиву: " . htmlspecialchars($ex->getMessage()));
}

/* ===================== ЧАСТЬ 2 ===================== */
echo "<h2>Часть 2. Работа с датами</h2>";

/* 1. 15 марта 2025 года, 10:25:00 в формате timestamp */
$timestamp1 = mktime(10, 25, 0, 3, 15, 2025);
printLine("1. Timestamp для 15.03.2025 10:25:00: $timestamp1");

/* 2. Разница между 2 октября 1990 08:05:59 и текущим временем */
$oldTimestamp = mktime(8, 5, 59, 10, 2, 1990);
$diffSeconds = time() - $oldTimestamp;
printLine("2. Разница между 02.10.1990 08:05:59 и текущим моментом: $diffSeconds секунд");

/* 3. Текущая дата-время */
printLine("3. Текущая дата и время: " . date('Y.m.d H:i:s'));

/* 4. 1 сентября текущего года */
$currentYear = date('Y');
$septFirst = mktime(0, 0, 0, 9, 1, $currentYear);
printLine("4. 1 сентября текущего года: " . date('Y.m.d', $septFirst));

/* 5. День недели словом для 2 февраля 2000 года */
$week = ['воскресенье', 'понедельник', 'вторник', 'среда', 'четверг', 'пятница', 'суббота'];
$day2000 = date('w', mktime(0, 0, 0, 2, 2, 2000));
printLine("5. 2 февраля 2000 года был: " . $week[$day2000]);

/* 6. Текущий день недели и день недели для 12.06.2016 */
$currentDay = $week[date('w')];
$birthdayDay = $week[date('w', strtotime('2016-06-12'))];
printLine("6. Сегодня: $currentDay");
printLine("6. 12.06.2016 был: $birthdayDay");

/* 7. Форма сравнения двух дат */
echo '<h2>7. Сравнение двух дат</h2>
<form action="" method="post">
    <label for="date1">Первая дата:</label>
    <input id="date1" type="date" name="date1" value="' . htmlspecialchars($date1) . '">

    <label for="date2">Вторая дата:</label>
    <input id="date2" type="date" name="date2" value="' . htmlspecialchars($date2) . '">

    <br>
    <button type="submit">Сравнить даты</button>
</form>';

if ($compareResult !== '') {
    printLine("7. " . htmlspecialchars($compareResult));
}

/* 8. Преобразование даты */
$dateString = '2025-12-31';
$convertedDate = date('d-m-Y', strtotime($dateString));
printLine("8. Дата $dateString в формате день-месяц-год: $convertedDate");

/* 9. Операции с датой 2000.02.03 */
$baseDate = '2000-02-03';

$datePlus2Days = date_create($baseDate);
date_modify($datePlus2Days, '+2 days');

$datePlus1Month3Days = date_create($baseDate);
date_modify($datePlus1Month3Days, '+1 month +3 days');

$datePlus1Year = date_create($baseDate);
date_modify($datePlus1Year, '+1 year');

$dateMinus3Days = date_create($baseDate);
date_modify($dateMinus3Days, '-3 days');

printLine("9. Дата 2000.02.03 + 2 дня: " . date_format($datePlus2Days, 'd.m.Y'));
printLine("9. Дата 2000.02.03 + 1 месяц и 3 дня: " . date_format($datePlus1Month3Days, 'd.m.Y'));
printLine("9. Дата 2000.02.03 + 1 год: " . date_format($datePlus1Year, 'd.m.Y'));
printLine("9. Дата 2000.02.03 - 3 дня: " . date_format($dateMinus3Days, 'd.m.Y'));

/* 10. Сколько дней осталось до Нового года */
$nextYear = date('Y') + 1;
$newYearTimestamp = strtotime($nextYear . '-01-01');
$daysLeft = ceil(($newYearTimestamp - time()) / 86400);
printLine("10. До Нового года осталось: $daysLeft дней");

echo '</div></body></html>';

restore_error_handler();
?>
