<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'METHOD_NOT_ALLOWED']);
    exit;
}

$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody ?: '', true);

if (!is_array($data) || empty($data)) {
    $data = $_POST;
}

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'INVALID_PAYLOAD']);
    exit;
}

// Honeypot spam trap: acknowledge silently without sending
$honeypot = trim((string) ($data['honeypot'] ?? ''));
if ($honeypot !== '') {
    echo json_encode(['ok' => true]);
    exit;
}

function cleanHeaderValue(string $val): string {
    return trim((string) preg_replace('/[\r\n\0]+/', ' ', $val));
}

$fullName = cleanHeaderValue((string) ($data['fullName'] ?? ''));
$email = cleanHeaderValue((string) ($data['email'] ?? ''));
$phone = trim((string) ($data['phone'] ?? ''));
$dateFrom = cleanHeaderValue((string) ($data['dateFrom'] ?? ''));
$dateTo = cleanHeaderValue((string) ($data['dateTo'] ?? ''));
$personsRaw = (int) ($data['persons'] ?? 0);
$comment = trim((string) ($data['comment'] ?? ''));
$lang = cleanHeaderValue((string) ($data['lang'] ?? 'hr'));

if (
    $fullName === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) ||
    $dateTo <= $dateFrom
) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'INVALID_FIELDS']);
    exit;
}

$persons = max(1, min(6, $personsRaw > 0 ? $personsRaw : 1));
$dtFrom = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFrom);
$dtTo = DateTimeImmutable::createFromFormat('!Y-m-d', $dateTo);
$nights = ($dtFrom && $dtTo) ? (int) $dtFrom->diff($dtTo)->days : (int) ($data['nightsCount'] ?? 0);

$recipientEmail = 'info@leonardo-house.com';
$trimmedName = function_exists('mb_substr') ? mb_substr($fullName, 0, 80, 'UTF-8') : substr($fullName, 0, 80);
$safeNameForHeader = str_replace(['"', '<', '>'], '', $trimmedName);

$subjectPlain = sprintf('Leonardo House — Novo povpraševanje: %s (%s – %s)', $safeNameForHeader, $dateFrom, $dateTo);
$encodedSubject = '=?UTF-8?B?' . base64_encode($subjectPlain) . '?=';
$encodedFromName = '=?UTF-8?B?' . base64_encode('Leonardo House Web') . '?=';
$encodedReplyName = '=?UTF-8?B?' . base64_encode($safeNameForHeader) . '?=';

$bodyLines = [
    'Novo povpraševanje / upit s spletne strani Leonardo House',
    '==========================================================',
    '',
    'Prihod / Dolazak:   ' . $dateFrom . ' (po 15:00)',
    'Odhod / Odlazak:    ' . $dateTo . ' (pred 10:00)',
    'Število nočitev:    ' . $nights,
    'Število oseb:       ' . $persons,
    '',
    'Ime in priimek:     ' . $fullName,
    'E-naslov gosta:     ' . $email,
    'Telefon:            ' . ($phone !== '' ? $phone : '—'),
    'Jezik obrazca:      ' . strtoupper($lang),
    '',
    'Opomba / posebne želje:',
    ($comment !== '' ? $comment : 'Brez dodatnih opomb.'),
    '',
    '----------------------------------------------------------',
    'Poslano s spletnega obrazca: https://leonardo-house.com/',
];

$messageBody = implode("\r\n", $bodyLines);

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: ' . $encodedFromName . ' <' . $recipientEmail . '>',
    'Reply-To: ' . $encodedReplyName . ' <' . $email . '>',
    'X-Mailer: PHP/' . PHP_VERSION,
];

$headersString = implode("\r\n", $headers);

$sent = @mail($recipientEmail, $encodedSubject, $messageBody, $headersString, '-f ' . $recipientEmail);
if (!$sent) {
    $sent = @mail($recipientEmail, $encodedSubject, $messageBody, $headersString);
}

if (!$sent) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'MAIL_SEND_FAILED']);
    exit;
}

echo json_encode(['ok' => true]);
