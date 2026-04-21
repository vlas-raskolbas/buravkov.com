<?php
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$name = $_POST['name'] ?? '';
$gender = $_POST['gender'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$email = trim($email);
$name = trim($name);
$gender = trim($gender);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат отправки формы</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <div class="section">
            <h2>Результат отправки формы</h2>

            <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
                <div class="result">Форма не была отправлена методом POST.</div>
            <?php elseif ($email === '' || $password === ''): ?>
                <div class="result">Ошибка: поля email и password обязательны для заполнения.</div>
            <?php elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
                <div class="result">Ошибка: введён некорректный email.</div>
            <?php elseif ($confirmPassword !== '' && $password !== $confirmPassword): ?>
                <div class="result">Ошибка: пароли не совпадают.</div>
            <?php else: ?>
                <div class="result">
                    <p><strong>Имя:</strong> <?= htmlspecialchars($name) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                    <p><strong>Пол:</strong> <?= htmlspecialchars($gender) ?></p>
                    <p>Форма успешно отправлена.</p>
                </div>
            <?php endif; ?>

            <p><a href="index.php">Вернуться назад</a></p>
        </div>
    </div>
</body>
</html>
