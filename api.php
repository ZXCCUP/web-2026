<?php

$method = $_SERVER['REQUEST_METHOD'];

if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не разрешен. Используйте POST']);
    exit;
}

header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!isset($data['image']) || empty($data['image'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Поле "image" обязательно']);
    exit;
}

if (!isset($data['filename']) || empty($data['filename'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Поле "filename" обязательно']);
    exit;
}

$imageData = $data['image'];
$filename = $data['filename'];

if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
    $imageData = substr($imageData, strpos($imageData, ',') + 1);
    $type = strtolower($type[1]);
    
    if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Неподдерживаемый формат изображения']);
        exit;
    }
    
    $imageData = base64_decode($imageData);
    
    if (!pathinfo($filename, PATHINFO_EXTENSION)) {
        $filename .= '.' . $type;
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Неверный формат изображения. Ожидается base64 data URL']);
    exit;
}

$uploadDir = __DIR__ . '/static';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['error' => 'Не удалось создать папку для загрузки']);
        exit;
    }
}

$filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $filename);
$filepath = $uploadDir . '/' . $filename;

if (file_put_contents($filepath, $imageData)) {
    echo json_encode([
        'success' => true,
        'message' => 'Изображение успешно загружено',
        'file_path' => '/static/' . $filename,
        'filename' => $filename
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка при сохранении файла']);
}