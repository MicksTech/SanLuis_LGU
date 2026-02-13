<?php
session_start();
include_once __DIR__ . "../Controllers/Connection/db_conn.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM userprofile WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $role['role'];
            header("Location: homePage.php");
            exit;
        } else {
            header("Location: loginForm.php");
            exit;
        }
    } else {
        header("Location: loginForm.php");
        exit;
    }

    $stmt->close();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- Bootstrap 5 Local -->
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
</head>

<body class="min-vh-100 d-flex justify-content-center align-items-center"
    style="background:url('./Asset/img/Bg.jpg') center center no-repeat; background-size:cover;">

    <div class="card shadow" style="max-width: 800px; width: 90%;">
        <div class="row g-0">

            <!-- LOGO -->
            <div class="col-md-5 hidden-sm d-md-flex justify-content-center align-items-center p-4">
                <img src="./Asset/img/Logo.jpg" class="img-fluid" alt="Logo">
            </div>

            <!-- FORM -->
            <div class="col-md-7 p-4">
                <h3 class="text-center mb-4 text-uppercase fw-bold text-primary">Login</h3>

                <form method="POST" id="loginForm">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>

                        <div class="form-check mt-2">
                            <input type="checkbox" class="form-check-input" onclick="show()">
                            <label class="form-check-label" id="show-password" for="showPass">Show password</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3 text-uppercase fw-medium">
                        Login
                    </button>

                    <div class="text-center gap-4 d-flex">
                        <a href="./scholar/ScholarRegister.php" class="text-decoration-none text-capitalize fw-medium">
                            Register scholar
                        </a>
                        <a href="./AdminUser/CreateAccUserAdmin.php" class="text-decoration-none text-capitalize fw-medium">Create Account</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script src="./bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script src="./node_modules/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script src="./Asset/js/loginForm.js"></script>
</body>

</html>