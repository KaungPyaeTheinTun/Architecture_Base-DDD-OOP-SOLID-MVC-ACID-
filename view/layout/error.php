<?php
$status = $templateStatus ?? http_response_code() ?: 500;
$title = $templateTitle ?? 'Error';

$message = 'We\'re sorry for the inconvenience. We are solving the issue as long as possible.';
if ($status !== 500) {
    $message = 'The requested page could not be served. Please check the URL or try again later.';
}

$errorDetails = '';
if (!empty($_SESSION['errors']['server'][0])) {
    $errorDetails = htmlspecialchars($_SESSION['errors']['server'][0], ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($status . ' ' . $title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 100px;
            font-size: 1.5rem;
        }

        .error {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }

        .error h1 {
            color: #c0392b;
        }

        .error p {
            color: #555;
        }

        .error .detail {
            margin-top: 20px;
            color: #888;
            word-break: break-word;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <div class="error">
        <h1><?= htmlspecialchars($status . ' ' . $title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($errorDetails): ?>
            <div class="detail"><?= $errorDetails ?></div>
        <?php endif; ?>
        <p><a href="/">Return Home</a></p>
    </div>
</body>

</html>