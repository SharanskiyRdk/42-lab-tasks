
<?php

require_once __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

$client = new Client([
    'timeout' => 15
]);

try {

    // ==========================================
    // 1. GET-запрос к погодному API
    // ==========================================

    echo "Отправка GET-запроса...\n";

    $response = $client->request(
        'GET',
        'https://wttr.in/London',
        [
            'query' => [
                'format' => 'j1'
            ],
            'headers' => [
                'Accept' => 'application/json'
            ],
            'http_errors' => false
        ]
    );

    // Получаем HTTP-статус
    $statusCode = $response->getStatusCode();

    echo "Статус GET: $statusCode\n";

    // Проверяем статус ответа
    if ($statusCode !== 200) {
        echo "Ошибка: сервер погоды вернул статус $statusCode\n";
        exit(1);
    }

    // Получаем тело ответа
    $body = (string) $response->getBody();

    // ==========================================
    // 2. Декодирование JSON
    // ==========================================

    $weatherData = json_decode(
        $body,
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    echo "JSON успешно декодирован!\n";

    // Проверяем наличие прогноза
    if (
        !isset($weatherData['weather']) ||
        !is_array($weatherData['weather'])
    ) {
        echo "Ошибка: данные о погоде отсутствуют\n";
        exit(1);
    }

    // ==========================================
    // 3. Получение первых трех результатов
    // ==========================================

    $firstThree = array_slice(
        $weatherData['weather'],
        0,
        3
    );

    // ==========================================
    // 4. Формирование нового JSON
    // ==========================================

    $newData = [
        'status' => [
            'code' => $statusCode,
            'message' => 'OK'
        ],
        'results' => $firstThree
    ];

    $jsonData = json_encode(
        $newData,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_THROW_ON_ERROR
    );

    echo "\nСформированный JSON:\n";
    echo $jsonData . "\n";

    // ==========================================
    // 5. POST-запрос ко второму API
    // ==========================================

    echo "\nОтправка POST-запроса...\n";

    $postResponse = $client->request(
        'POST',
        'https://jsonplaceholder.typicode.com/posts',
        [
            'json' => $newData,
            'headers' => [
                'Accept' => 'application/json'
            ],
            'http_errors' => false
        ]
    );

    // Получаем статус POST-запроса
    $postStatus = $postResponse->getStatusCode();

    echo "Статус POST: $postStatus\n";

    // Проверяем успешность отправки
    if ($postStatus < 200 || $postStatus >= 300) {
        echo "Ошибка: POST-запрос завершился неудачно\n";
        exit(1);
    }

    // Получаем ответ второго API
    $postBody = (string) $postResponse->getBody();

    // Декодируем ответ
    $postResult = json_decode(
        $postBody,
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    // ==========================================
    // 6. Вывод окончательного результата
    // ==========================================

    echo "\nОкончательный результат:\n";

    echo json_encode(
        $postResult,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_THROW_ON_ERROR
    );

    echo "\n\nРабота программы завершена!\n";

} catch (JsonException $e) {

    echo "Ошибка обработки JSON: " . $e->getMessage() . "\n";

} catch (GuzzleException $e) {

    echo "Ошибка HTTP-запроса: " . $e->getMessage() . "\n";

}

?>
