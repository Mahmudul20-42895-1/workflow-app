<?php
declare(strict_types=1);

// upload.php - Handles profile avatar image upload
header('Content-Type: application/json; charset=utf-8');

// If within Laravel context or standalone
function get_current_user_id(): int
{
    if (class_exists(\Illuminate\Support\Facades\Auth::class)) {
        $id = \Illuminate\Support\Facades\Auth::id();
        if ($id) return (int) $id;
    }
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return (int) ($_SESSION['user_id'] ?? 1);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'No photo uploaded or upload error occurred.']);
    exit;
}

$file = $_FILES['photo'];
$tmpPath = $file['tmp_name'];

// Validate image
$imageInfo = @getimagesize($tmpPath);
if ($imageInfo === false) {
    http_response_code(400);
    echo json_encode(['error' => 'Uploaded file is not a valid image.']);
    exit;
}

$allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
if (!in_array($imageInfo[2], $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Only JPG, PNG, and WebP images are allowed.']);
    exit;
}

$userId = get_current_user_id();
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$extension = 'jpg';
if ($imageInfo[2] === IMAGETYPE_PNG) {
    $extension = 'png';
} elseif ($imageInfo[2] === IMAGETYPE_WEBP) {
    $extension = 'webp';
}

$fileName = 'avatar_user_' . $userId . '_' . time() . '.' . $extension;
$destination = $uploadDir . '/' . $fileName;

if (!move_uploaded_file($tmpPath, $destination)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save uploaded file.']);
    exit;
}

$publicPath = '/uploads/' . $fileName;

echo json_encode([
    'success' => true,
    'img' => $publicPath,
    'path' => $publicPath,
    'message' => 'Profile photo uploaded successfully.'
]);
