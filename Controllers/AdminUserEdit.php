<?php 
session_start();
require __DIR__ . "/../Connection/db_conn.php";

if (!isset($_SESSION['username'])) {
    header('Location: ../loginForm.php');
    exit;
}

$username = $_SESSION['username'];

// Fetch existing data
$sql = "SELECT username, role, image FROM userprofile WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $currentUsername = $row['username'];
    $currentRole = $row['role'];
    $profileImage = $row['image'] ? "../uploads/" . $row['image'] : "../Asset/img/Logo.jpg";
} else {
    die("User not found.");
}
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $newUsername = trim($_POST['username']);
    $newPassword = trim($_POST['password']);
    $newRole = trim($_POST['role']);

    // Validate
    if (empty($newUsername) || empty($newPassword) || empty($newRole)) {
        die("All fields are required.");
    }

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (!in_array($imageExt, $allowed)) {
            die('Only JPG, JPEG, PNG, GIF files are allowed.');
        }

        $newImageName = uniqid('profile_', true) . '.' . $imageExt;
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        move_uploaded_file($imageTmp, $uploadDir . $newImageName);
    } else {
        $newImageName = $row['image']; // Keep existing image if no new file
    }

    // Hash password
    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update database
    $sqlUpdate = "UPDATE userprofile SET username = ?, password = ?, role = ?, image = ? WHERE username = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("sssss", $newUsername, $passwordHash, $newRole, $newImageName, $username);

    if ($stmtUpdate->execute()) {
        $_SESSION['username'] = $newUsername; // Update session
        $_SESSION['role'] = $newRole;
        header('Location: ../UserEdit.php'); // Redirect to profile
        exit;
    } else {
        die("Update failed: " . $stmtUpdate->error);
    }
    $stmtUpdate->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <title>Edit Profile</title>
</head>
<body class="min-vh-100 d-flex justify-content-center align-items-center"
      style="background:url('../Asset/img/Bg.jpg') center center no-repeat; background-size:cover;">
    
    <div class="h-100 w-50 bg-white p-4 rounded shadow my-2">
        <h3 class="mb-3 text-center">Edit Profile</h3>
        <form method="post" enctype="multipart/form-data">
            <!-- Image -->
            <div class="mb-3">
                <label for="image" class="form-label">Profile Image</label>
                <input type="file" name="image" id="image" class="form-control">
                <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="profile" class="rounded-circle mt-2" width="100" height="100" style="object-fit: cover;">
            </div>

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($currentUsername); ?>" required>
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
                    <option value="User" <?php if($currentRole == 'User') echo 'selected'; ?>>User</option>
                    <option value="Admin" <?php if($currentRole == 'Admin') echo 'selected'; ?>>Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Profile</button>
        </form>
    </div>
</body>
</html>
