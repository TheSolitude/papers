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

if ($ext === 'pdf') {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title><?= htmlspecialchars($file) ?></title>
        <style>
            body, html {
                margin: 0;
                padding: 0;
                height: 100vh;
                width: 100vw;
                overflow: hidden;
            }
            #pdf-viewer {
                width: 100%;
                height: 100%;
                border: none;
            }
        </style>
    </head>
    <body>
        <iframe id="pdf-viewer" src="pdf-view.php?category=<?= urlencode($category) ?>&file=<?= urlencode($file) ?>"></iframe>
    </body>
    </html>
    <?php
} else if ($ext === 'tex') {
    $content = file_get_contents($filePath);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title><?= htmlspecialchars($file) ?></title>
        <script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
        <style>
            body { 
                max-width: 800px; 
                margin: 2rem auto; 
                padding: 0 1rem; 
                font-family: Arial, sans-serif;
                background: #f5f5f5;
            }
            pre { 
                white-space: pre-wrap;
                background: white;
                padding: 1rem;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            h1 {
                color: #333;
                border-bottom: 2px solid #ddd;
                padding-bottom: 0.5rem;
            }
        </style>
    </head>
    <body>
        <h1><?= htmlspecialchars($file) ?></h1>
        <pre><?= htmlspecialchars($content) ?></pre>
    </body>
    </html>
    <?php
}
?>