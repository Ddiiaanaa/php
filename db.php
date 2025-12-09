<?php
session_start(); 

if (!isset($_SESSION['zapysy'])) {
    $_SESSION['zapysy'] = [
        ['id' => 1, 'title' => 'вступ до php', 'text' => 'php - це мова скриптів.', 'cat' => 'backend', 'date' => '2023-10-01'],
        ['id' => 2, 'title' => 'html та css', 'text' => 'основи верстки веб-сторінок.', 'cat' => 'frontend', 'date' => '2023-10-05'],
        ['id' => 3, 'title' => 'безпека в web', 'text' => 'як захиститися від хакерських атак і вірусів.', 'cat' => 'security', 'date' => '2023-11-12'],
        ['id' => 4, 'title' => 'laravel framework', 'text' => 'потужний інструмент для розробки.', 'cat' => 'backend', 'date' => '2023-12-01'],
        ['id' => 5, 'title' => 'git та github', 'text' => 'системи контролю версій.', 'cat' => 'devops', 'date' => '2024-01-15'],
        ['id' => 6, 'title' => 'docker basics', 'text' => 'контейнеризація додатків.', 'cat' => 'devops', 'date' => '2024-02-20'],
        ['id' => 7, 'title' => 'rest api design', 'text' => 'архітектура додатків.', 'cat' => 'backend', 'date' => '2024-03-10'],
        ['id' => 8, 'title' => 'sql бази даних', 'text' => 'зберігання інформації.', 'cat' => 'database', 'date' => '2024-04-05'],
        ['id' => 9, 'title' => 'javascript es6', 'text' => 'нові стандарти мови.', 'cat' => 'frontend', 'date' => '2024-05-01'],
        ['id' => 10, 'title' => 'linux термінал', 'text' => 'робота з командним рядком.', 'cat' => 'system', 'date' => '2024-06-12'],
    ];
}
$pdo = null;
?>