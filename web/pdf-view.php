<?php
$file = $_GET['file'] ?? '';
$category = $_GET['category'] ?? '';
$allowedCategories = ['biology', 'chemistry', 'physics'];

if (!in_array($category, $allowedCategories) || !$file) {
    http_response_code(400);
    echo 'Invalid request';
    exit;
}

$filePath = __DIR__ . "/$category/$file";
if (!file_exists($filePath)) {
    http_response_code(404);
    echo 'File not found';
    exit;
}

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
if ($ext !== 'pdf') {
    http_response_code(400);
    echo 'Not a PDF file';
    exit;
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($filePath);