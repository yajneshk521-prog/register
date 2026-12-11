<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'errors' => ['form' => 'POST required.']]);
    exit;
}

function clean(string $key): string {
    return trim(strip_tags((string)($_POST[$key] ?? '')));
}

$d = [
    'fullName'     => clean('fullName'),
    'email'        => clean('email'),
    'phone'        => clean('phone'),
    'dob'          => clean('dob'),
    'gender'       => clean('gender'),
    'organization' => clean('organization'),
    'city'         => clean('city'),
    'ticket'       => clean('ticket'),
    'comments'     => mb_substr(clean('comments'), 0, 300),
];
$allowedSessions = ['AI & ML', 'Cloud', 'Web Development', 'Cybersecurity'];
$sessions = array_values(array_intersect($allowedSessions, array_map(fn($s) => html_entity_decode((string)$s), (array)($_POST['sessions'] ?? []))));

$errors = [];
if (!preg_match("/^[A-Za-z][A-Za-z .'-]{1,59}$/", $d['fullName'])) $errors['fullName'] = 'Enter a valid name.';
if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL))               $errors['email'] = 'Enter a valid email.';
if (!preg_match('/^[6-9]\d{9}$/', $d['phone']))                    $errors['phone'] = 'Enter a valid 10-digit number.';
$dt = DateTime::createFromFormat('Y-m-d', $d['dob']);
if (!$dt || $dt > new DateTime())                                  $errors['dob'] = 'Enter a valid date of birth.';
if (!in_array($d['gender'], ['Female', 'Male', 'Other'], true))    $errors['gender'] = 'Select a gender.';
if (strlen($d['organization']) < 2)                                $errors['organization'] = 'Enter your organization.';
if (strlen($d['city']) < 2)                                        $errors['city'] = 'Enter your city.';
if (!in_array($d['ticket'], ['Student', 'Professional', 'Speaker'], true)) $errors['ticket'] = 'Select a ticket.';
if (!$sessions)                                                    $errors['sessions'] = 'Pick at least one session.';
if (($_POST['agree'] ?? '') !== '1')                               $errors['agree'] = 'Please confirm before submitting.';

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$d['dob']         = $dt->format('d M Y');
$d['sessions']    = $sessions;
$d['ref']         = 'REG-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
$d['submittedAt'] = (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('d M Y, h:i A') . ' IST';

// Optional: append to a log file (ephemeral on most free cloud hosts).
@file_put_contents(sys_get_temp_dir() . '/registrations.log', json_encode($d) . PHP_EOL, FILE_APPEND | LOCK_EX);

echo json_encode(['success' => true, 'data' => $d]);
