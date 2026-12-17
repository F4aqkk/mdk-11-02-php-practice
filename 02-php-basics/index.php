<?php

declare(strict_types=1);

$name = 'Алексей Смирнов';
$age = 19;
$speciality = 'Информационные системы и программирование';
$college = 'Учебный колледж';
$course = 2;

$firstNumber = 10;
$secondNumber = 5;
$multiplier = 2;
$result = ($firstNumber + $secondNumber) * $multiplier;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Моя первая PHP-страница</title>
</head>
<body>
    <main>
        <h1>Моя первая PHP-страница</h1>
        <p>Имя: <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Возраст: <?php echo $age; ?></p>
        <p>Специальность: <?php echo htmlspecialchars($speciality, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Колледж: <?php echo htmlspecialchars($college, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>Курс: <?php echo $course; ?></p>
        <p>Результат: <?php echo '(' . $firstNumber . ' + ' . $secondNumber . ') × ' . $multiplier . ' = ' . $result; ?></p>
    </main>
</body>
</html>
