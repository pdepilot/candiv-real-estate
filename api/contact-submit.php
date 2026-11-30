<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'message' => 'Method not allowed. Only POST requests are accepted.'
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $name = trim((string)($_POST['name'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
    $type = trim((string)($_POST['enquiry_type'] ?? ''));
    $loc = trim((string)($_POST['preferred_location'] ?? ''));
    $msg = trim((string)($_POST['message'] ?? ''));

    $minRaw = trim((string)($_POST['min_budget'] ?? ''));
    $maxRaw = trim((string)($_POST['max_budget'] ?? ''));
    $min = $minRaw !== '' ? (float)$minRaw : null;
    $max = $maxRaw !== '' ? (float)$maxRaw : null;

    // Validation
    if ($name === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please provide your full name.']);
        exit;
    }

    if ($phone === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please provide a valid phone number.']);
        exit;
    }

    if (!$email) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please enter a valid email address.']);
        exit;
    }

    if ($type === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please select an enquiry type.']);
        exit;
    }

    if ($msg === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please include your enquiry message or requirements.']);
        exit;
    }

    if ($min !== null && $max !== null && $min > $max) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Minimum budget cannot be greater than maximum budget.']);
        exit;
    }

    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO contacts (full_name, phone, email, enquiry_type, preferred_location, min_budget, max_budget, message, status, ip_address) ' .
        'VALUES (?, ?, ?, ?, ?, ?, ?, ?, "new", ?)'
    );

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $stmt->execute([
        $name,
        $phone,
        $email,
        $type,
        $loc !== '' ? $loc : null,
        $min,
        $max,
        $msg,
        $ip
    ]);

    $insertId = (int)$pdo->lastInsertId();

    echo json_encode([
        'ok' => true,
        'id' => $insertId,
        'message' => 'Thank you, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '! Your enquiry has been received. A CANDIV consultant will contact you shortly.'
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'An error occurred while submitting your enquiry. Please contact us directly at +234 707 146 0320.'
    ]);
}
