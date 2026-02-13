<?php
// 404.php
http_response_code(404); // Proper HTTP 404 status
$requested_url = $_SERVER['REQUEST_URI'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 Not Found</title>
    <link rel="stylesheet" href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body class="d-flex flex-column justify-content-center align-items-center vh-100 bg-danger text-white text-center">

    <h1 class="display-1 fw-bold">404</h1>
    <p class="fs-4">Oops! The page <strong><?= htmlspecialchars($requested_url) ?></strong> was not found.</p>
    <a href="../loginForm.php" class="btn btn-light btn-lg mt-3">Go to Homepage</a>
    <hr class="border-light w-50 mt-4">
    <address class="mt-2">Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.2.12 Server at localhost Port 80</address>

</body>
</html>
