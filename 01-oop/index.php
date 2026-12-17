<?php

declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/Subject.php';
require_once __DIR__ . '/Grade.php';

$alexey = new Student('Алексей Смирнов', 'ИСП-25');
$maria = new Student('Мария Волкова', 'ИСП-25');
$webDevelopment = new Subject('Веб-разработка');
$databases = new Subject('Базы данных');

$grades = [
    new Grade($alexey, $webDevelopment, 5),
    new Grade($alexey, $databases, 4),
    new Grade($maria, $webDevelopment, 2),
    new Grade($maria, $databases, 5),
];

$invalidValue = 6;
try {
    $grades[0]->setValue($invalidValue);
} catch (InvalidArgumentException $error) {
    $validationMessage = $error->getMessage();
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Электронный журнал</title>
</head>
<body>
    <main>
        <h1>Электронный журнал</h1>
        <table>
            <caption>Оценки по дисциплинам</caption>
            <thead>
                <tr>
                    <th scope="col">Студент</th>
                    <th scope="col">Дисциплина</th>
                    <th scope="col">Оценка</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grades as $grade): ?>
                    <tr>
                        <td><?= htmlspecialchars($grade->getStudent()->getDisplayName(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($grade->getSubject()->getName(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $grade->getValue() ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php if (isset($validationMessage)): ?>
            <p>
                Попытка поставить оценку <?= $invalidValue ?>:
                <?= htmlspecialchars($validationMessage, ENT_QUOTES, 'UTF-8') ?>
                В журнале осталась оценка <?= $grades[0]->getValue() ?>.
            </p>
        <?php endif; ?>
    </main>
</body>
</html>
