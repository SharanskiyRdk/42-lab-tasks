<?php

$filename = 'students.txt';

if (!file_exists($filename)) {
    echo "Ошибка: файл $filename не найден\n";
    exit(1);
}

$lines = file($filename);

if (empty($lines)) {
    echo "Ошибка: файл пуст\n";
    exit(1);
}

$students = [];

foreach ($lines as $line) {
    $parts = explode(';', $line);

    if (count($parts) !== 2) {
        echo "Предупреждение: некорректная строка '$line', пропускаем\n";
        continue;
    }

    $name = trim($parts[0]);
    $gradesStr = trim($parts[1]);

    $grades = array_map('floatval', explode(',', $gradesStr));

    if (empty($grades)) {
        echo "Предупреждение: у студента $name нет оценок, пропускаем\n";
        continue;
    }

    $average = array_sum($grades) / count($grades);

    $students[] = [
        'name' => $name,
        'grades' => $grades,
        'average' => $average
    ];
}

if (empty($students)) {
    echo "Ошибка: нет данных для обработки\n";
    exit(1);
}

usort($students, function($a, $b) {
    return $b['average'] <=> $a['average'];
});

foreach ($students as $student) {
    echo sprintf("%s: %.2f\n", $student['name'], $student['average']);
}

$best = $students[0];
echo "\nЛучший студент: {$best['name']}\n";