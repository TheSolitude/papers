<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LHC Anomalies</title>
    <link rel="stylesheet" href="../paper-style.css">
    <style>
        /* Physics-specific theme */
        body {
            background: linear-gradient(135deg, #880e4f 0%, #ad1457 100%);
            color: #f8bbd0;
        }
        .container h1, .container h2, .container h3, .container h4, .container h5, .container h6 {
            color: #f8bbd0;
            border-bottom-color: #c2185b;
        }
        .container a {
            color: #f06292;
        }
        .back-link {
            background: rgba(136, 14, 79, 0.7);
            color: #f06292;
        }
        .back-link:hover {
            background: rgba(136, 14, 79, 0.9);
            color: #fce4ec;
        }
    </style>
</head>
<body>
    <a href="index.html" class="back-link">&larr; Back to Physics</a>
    <div class="container">
        <?php
            $doc = new DOMDocument();
            $doc->loadHTMLFile('LHC Anomalies.html');
            $body = $doc->getElementsByTagName('body')->item(0);
            foreach ($body->childNodes as $child) {
                echo $doc->saveHTML($child);
            }
        ?>
    </div>
</body>
</html>
