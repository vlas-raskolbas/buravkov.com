<?php
?>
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
