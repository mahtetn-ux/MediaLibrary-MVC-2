<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
        }

        p {
            font-size: 18px;
            color: #555;
        }
    </style>
    <title>Not Found</title>
</head>

<body>

    <h1>404 - Page Not Found</h1>

    <p>
        <?= htmlspecialchars($message ?? 'The page you requested does not exist.') ?>
    </p>

    <a href="index.php">Go Home</a>

</body>

</html>