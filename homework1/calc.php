<?php

echo "Введите первое число: ";

$num1 = trim(fgets(STDIN));

if (!is_numeric($num1)) {
    echo "число неккоректное";
    exit(1);
}

$num1 = (float)$num1;

echo "Введите второе число: ";

$num2 = trim(fgets(STDIN));

if (!is_numeric($num2)) {
    echo "число неккоректное";
    exit(1);
}

$num2 = (float)$num2;

echo "Введите операцию (+,-,/,*)";

$operator = trim(fgets(STDIN));

switch ($operator) {
    case '+':
        $result = $num1 + $num2;
        echo "Результат: $num1 + $num2 = $result\n";
        break;

    case '-':
        $result = $num1 - $num2;
        echo "Результат: $num1 - $num2 = $result\n";
        break;

    case '*':
        $result = $num1 * $num2;
        echo "Результат: $num1 * $num2 = $result\n";
        break;

    case '/':
        if ($num2 == 0) {
            echo "Ошибка: деление на ноль\n";
            exit(1);
        }
        $result = $num1 / $num2;
        echo "Результат: $num1 / $num2 = $result\n";
        break;

    default:
        echo "Ошибка: некорректный оператор. Используйте +, -, * или /\n";
        exit(1);
}