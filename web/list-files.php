<?php
header('Content-Type: application/json');

$category = $_GET['category'] ?? '';
$allowedCategories = ['biology', 'chemistry', 'physics'];

if (!in_array($category, $allowedCategories)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid category']);
    exit;
}

$dir = __DIR__ . "/$category";
$files = scandir($dir);
$result = array();

foreach ($files as $file) {
    if ($file === '.' || $file === '..' || $file === 'index.html' || $file === 'biology.css' || 
        $file === 'chemistry.css' || $file === 'physics.css' || $file === 'file-list.js') {
        continue;
    }
    
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, ['pdf', 'tex'])) {
        $result[] = $file;
    }
}

echo json_encode($result);