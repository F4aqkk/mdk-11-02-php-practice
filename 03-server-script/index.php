<?php

declare(strict_types=1);

$fullName = 'Смирнов Алексей Игоревич';
$age = 19;
$group = 'ИСП-25';
$speciality = 'Информационные системы и программирование';
$grades = [5, 4, 4, 5];
$average = array_sum($grades) / count($grades);

if ($average >= 4.5) {
    $status = 'Отличный результат';
} elseif ($average >= 3.5) {
    $status = 'Хороший результат';
} elseif ($average >= 3.0) {
    $status = 'Удовлетворительно';
} else {
    $status = 'Нужно улучшить';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Результат студента</title>
</head>
<body>
    <main>
        <h1>Результат студента</h1>
        <?php
        echo '<p>ФИО: ' . htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>Возраст: ' . $age . '</p>';
        echo '<p>Группа: ' . htmlspecialchars($group, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>Специальность: ' . htmlspecialchars($speciality, ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<p>Оценки: ' . implode(', ', $grades) . '</p>';
        echo '<p>Средний балл: ' . number_format($average, 2, ',', ' ') . '</p>';
        echo '<p>Итоговый статус: ' . $status . '</p>';
        ?>
    </main>
</body>
</html>
