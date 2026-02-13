<?php
session_start();
include_once __DIR__ . "/../Controllers/Connection/db_conn.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    // --- Get form values ---
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    // --- Validate form ---
    if (empty($username) || empty($password) || empty($role)) {
        die('All fields are required.');
    }

    // --- Handle image upload ---
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (!in_array($imageExt, $allowed)) {
            die('Only JPG, JPEG, PNG, GIF files are allowed.');
        }

        // Generate unique file name to avoid overwriting
        $newImageName = uniqid('profile_', true) . '.' . $imageExt;
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        move_uploaded_file($imageTmp, $uploadDir . $newImageName);
    } else {
        $newImageName = null; // No image uploaded
    }

    // --- Hash password ---
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // --- Insert into database ---
    $sql = "INSERT INTO userprofile (image, username, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param('ssss', $newImageName, $username, $passwordHash, $role);

    if ($stmt->execute()) {
        header('Location: ../loginForm.php');
        exit;
    } else {
        die('Insert failed: ' . $stmt->error);
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <title>Create Account</title>
</head>
<body class="min-vh-100 d-flex justify-content-center align-items-center"
    style="background:url('../Asset/img/Bg.jpg') center center no-repeat; background-size:cover;">
    
    <div class="h-100 w-50 bg-white p-4 rounded shadow my-2">
        <h3 class="mb-3">Create Account</h3>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="id" class="form-label">ID</label>
                <input type="text" name="id" id="id" class="form-control" required>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label for="image" class="form-label">Profile Image</label>
                <input type="file" name="<?php echo htmlspecialchars($imageName) ?>" id="image" class="form-control" required>
            </div>

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <!-- Role -->
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="" disabled selected>--Select role--</option>
                    <option value="User">User</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">Create Account</button>

            <div class="mt-3 text-center">
                <a href="../loginForm.php">Already have an account?</a>
            </div>
        </form>
    </div>
</body>
</html>
