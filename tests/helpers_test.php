<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/helpers.php';
$_SESSION = [];
$question = captcha_question();
$expectedAnswer = $_SESSION['captcha_answer'];
if ($question === '' || verify_captcha_answer(['captcha_answer' => '0'])) {
    fwrite(STDERR, "An incorrect CAPTCHA answer was accepted.\n");
    exit(1);
}
if (verify_captcha_answer(['captcha_answer' => $expectedAnswer])) {
    fwrite(STDERR, "CAPTCHA answer was not consumed by an incorrect attempt.\n");
    exit(1);
}
$question = captcha_question();
$expectedAnswer = $_SESSION['captcha_answer'];
if ($question === '' || !verify_captcha_answer(['captcha_answer' => $expectedAnswer])) {
    fwrite(STDERR, "A correct CAPTCHA answer was rejected.\n");
    exit(1);
}
if (verify_captcha_answer(['captcha_answer' => $expectedAnswer])) {
    fwrite(STDERR, "A CAPTCHA answer was accepted more than once.\n");
    exit(1);
}
$valid = validate_event_input([
    'title' => 'Тестовое событие',
    'description' => 'Описание события',
    'event_date' => (new DateTimeImmutable('+2 days'))->format('Y-m-d\TH:i'),
    'location' => 'Кишинёв',
    'category' => 'Музыка',
    'price' => '10.50',
    'capacity' => '20',
]);
if ($valid['errors'] !== [] || $valid['data']['capacity'] !== 20 || $valid['data']['price'] !== '10.50') {
    fwrite(STDERR, "Valid event data was rejected or normalized incorrectly.\n");
    exit(1);
}
$invalid = validate_event_input([
    'title' => [],
    'description' => '',
    'event_date' => '2020-01-01T10:00',
    'location' => '',
    'category' => 'not-a-category',
    'price' => '-1',
    'capacity' => '0',
]);
if (count($invalid['errors']) < 6) {
    fwrite(STDERR, "Invalid event data did not report all expected errors.\n");
    exit(1);
}
if (text_excerpt('Кишинёв', 4) !== 'Киши…') {
    fwrite(STDERR, "Unicode excerpt was cut incorrectly.\n");
    exit(1);
}
echo "Event validation and Unicode excerpt tests passed.\n";
