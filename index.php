<?php
$calcResult = '';
$num1 = $_POST['num1'] ?? '';
$num2 = $_POST['num2'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operation'])) {
    $a = (float)$num1;
    $b = (float)$num2;
    $operation = $_POST['operation'];

    if ($operation === 'add') {
        $calcResult = $a + $b;
    } elseif ($operation === 'sub') {
        $calcResult = $a - $b;
    } elseif ($operation === 'mul') {
        $calcResult = $a * $b;
    } elseif ($operation === 'div') {
        if ($b == 0) {
            $calcResult = 'Ошибка: деление на 0 невозможно.';
        } else {
            $calcResult = $a / $b;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛЗ10 — Формы и калькулятор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Регистрация</h1>

            <form action="action.php" method="post" class="form-box">
                <label for="name">Имя:</label>
                <input id="name" type="text" name="name" placeholder="Введите имя">

                <label for="email">Почта:</label>
                <input id="email" type="email" name="email" placeholder="name@example.ru">

                <label for="password">Пароль:</label>
                <input id="password" type="password" name="password" placeholder="Введите пароль">

                <label for="confirm_password">Подтвердите пароль:</label>
                <input id="confirm_password" type="password" name="confirm_password" placeholder="Повторите пароль">

                <label for="gender">Пол:</label>
                <select id="gender" name="gender">
                    <option value="">Выберите пол</option>
                    <option value="male">Мужской</option>
                    <option value="female">Женский</option>
                </select>

                <label class="agree">
                    <input type="checkbox" name="agree">
                    Я согласен с условиями
                </label>

                <button type="submit">Зарегистрироваться</button>
            </form>
        </div>

        <div class="section">
            <h2>Калькулятор</h2>

            <form action="index.php" method="post" class="form-box">
                <label for="num1">Первое число:</label>
                <input id="num1" type="number" step="any" name="num1" value="<?= htmlspecialchars((string)$num1) ?>">

                <label for="num2">Второе число:</label>
                <input id="num2" type="number" step="any" name="num2" value="<?= htmlspecialchars((string)$num2) ?>">

                <button type="submit" name="operation" value="add">Сложить</button>
                <button type="submit" name="operation" value="sub">Вычесть</button>
                <button type="submit" name="operation" value="mul">Умножить</button>
                <button type="submit" name="operation" value="div">Разделить</button>
            </form>

            <?php if ($calcResult !== ''): ?>
                <div class="result">
                    <strong>Результат:</strong> <?= htmlspecialchars((string)$calcResult) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛЗ10 — Формы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Регистрация</h1>

              <form action="action.php" method="post" class="form-box">
                <label for="name">Имя:</label>
                <input id="name" type="text" name="name" placeholder="Введите имя">

                <label for="email">Почта:</label>
                <input id="email" type="email" name="email" placeholder="name@example.ru">

                <label for="password">Пароль:</label>
                <input id="password" type="password" name="password" placeholder="Введите пароль">

                <label for="confirm_password">Подтвердите пароль:</label>
                <input id="confirm_password" type="password" name="confirm_password" placeholder="Повторите пароль">

                <label for="gender">Пол:</label>
                <select id="gender" name="gender">
                    <option value="">Выберите пол</option>
                    <option value="male">Мужской</option>
                    <option value="female">Женский</option>
                </select>

                <label class="agree">
                    <input type="checkbox" name="agree">
                    Я согласен с условиями
                </label>

                <button type="submit">Зарегистрироваться</button>
            </form>
        </div>
    </div>
</body>
</html>
