<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thermokryptus</title>
    <link rel="stylesheet" href="../paper-style.css">
    <style>
        /* Biology-specific theme */
        body {
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
            color: #d8f3dc;
        }
        .container h1, .container h2, .container h3, .container h4, .container h5, .container h6 {
            color: #d8f3dc;
            border-bottom-color: #40916c;
        }
        .container a {
            color: #95d5b2;
        }
        .back-link {
            background: rgba(27, 67, 50, 0.7);
            color: #95d5b2;
        }
        .back-link:hover {
            background: rgba(27, 67, 50, 0.9);
            color: #d8f3dc;
        }
    </style>
</head>
<body>
    <a href="index.html" class="back-link">&larr; Back to Biology</a>
    <div class="container">
        <?php
            // Use DOMDocument to extract only the body content from the converted HTML
            $doc = new DOMDocument();
            // libxml_use_internal_errors(true); // Suppress HTML5 parsing warnings
            $doc->loadHTMLFile('thermokryptus.html');
            $body = $doc->getElementsByTagName('body')->item(0);
            foreach ($body->childNodes as $child) {
                echo $doc->saveHTML($child);
            }
        ?>
    </div>
</body>
</html>
