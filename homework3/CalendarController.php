<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CalendarController extends AbstractController
{
    private const WEEKDAYS = [
        'Понедельник',
        'Вторник',
        'Среда',
        'Четверг',
        'Пятница',
        'Суббота',
        'Воскресенье'
    ];

    private const MONTHS = [
        1 => 'Январь',
        2 => 'Февраль',
        3 => 'Март',
        4 => 'Апрель',
        5 => 'Май',
        6 => 'Июнь',
        7 => 'Июль',
        8 => 'Август',
        9 => 'Сентябрь',
        10 => 'Октябрь',
        11 => 'Ноябрь',
        12 => 'Декабрь'
    ];

    #[Route(
        '/calendar',
        name: 'calendar_default',
        methods: ['GET']
    )]
    #[Route(
        '/calendar/{format}',
        name: 'calendar_format',
        requirements: ['format' => 'table|list|weekends'],
        methods: ['GET']
    )]
    #[Route(
        '/calendar/{format}/{month}',
        name: 'calendar_month',
        requirements: [
            'format' => 'table|list|weekends',
            'month' => '\d{1,2}'
        ],
        methods: ['GET']
    )]
    public function index(
        ?string $format = 'table',
        ?int $month = null
    ): Response {

        // Проверяем формат календаря
        $allowedFormats = ['table', 'list', 'weekends'];

        if (!in_array($format, $allowedFormats, true)) {
            throw $this->createNotFoundException(
                'Неизвестный формат календаря'
            );
        }

        // Определяем текущий год
        $year = (int) date('Y');

        // Если месяц не указан, используем текущий
        $month = $month ?? (int) date('n');

        // Проверяем номер месяца
        if ($month < 1 || $month > 12) {
            throw new BadRequestHttpException(
                'Месяц должен быть от 1 до 12'
            );
        }

        // Первый день выбранного месяца
        $firstDay = new \DateTimeImmutable(
            sprintf('%04d-%02d-01', $year, $month)
        );

        // Количество дней в месяце
        $daysInMonth = (int) $firstDay->format('t');

        // День недели первого числа (1 = понедельник)
        $startDay = (int) $firstDay->format('N');

        $days = [];
        $weeks = [];

        // Формируем дни месяца
        for ($day = 1; $day <= $daysInMonth; $day++) {

            $date = new \DateTimeImmutable(
                sprintf('%04d-%02d-%02d', $year, $month, $day)
            );

            $weekday = (int) $date->format('N');

            $days[] = [
                'number' => $day,
                'weekday' => self::WEEKDAYS[$weekday - 1],
                'isWeekend' => $weekday >= 6
            ];
        }

        // Заполняем первую неделю пустыми ячейками
        $week = array_fill(0, $startDay - 1, null);

        // Распределяем дни по неделям
        foreach ($days as $day) {

            $week[] = $day;

            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
        }

        // Добавляем оставшиеся дни последней недели
        if (!empty($week)) {

            while (count($week) < 7) {
                $week[] = null;
            }

            $weeks[] = $week;
        }

        // Передаём данные в Twig
        return $this->render('index.html.twig', [
            'format' => $format,
            'month' => $month,
            'monthName' => self::MONTHS[$month],
            'year' => $year,
            'days' => $days,
            'weeks' => $weeks,
            'weekdays' => self::WEEKDAYS
        ]);
    }
}
