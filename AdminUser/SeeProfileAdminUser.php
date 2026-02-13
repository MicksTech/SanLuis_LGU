<?php 
session_start();
include_once __DIR__ . "/../Connection/db_conn.php";

if (!isset($_SESSION['username'])) {
    header('Location: ../loginForm.php');
    exit;
}

$username = $_SESSION['username'];

// Fetch role and profile image
$sql = "SELECT role, image FROM userprofile WHERE username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $role = $row['role'];
        $_SESSION['role'] = $role;

        $profileImage = $row['image'] ? "../uploads/" . $row['image'] : "../Asset/img/Logo.jpg";
    } else {
        // If user not found
        $role = '';
        $profileImage = "../Asset/img/Logo.jpg";
    }

    $stmt->close();
} else {
    die("Prepare failed: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
    <title>Profile</title>
</head>
<body class="min-vh-100 d-flex flex-column justify-content-center align-items-center text-white
            fw-bold fs-3 text-uppercase"
      style="background: url('../Asset/img/Bg.jpg') center/cover no-repeat;">

    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body text-center p-4">

                        <!-- Title -->
                        <h3 class="fw-bold text-primary text-uppercase mb-4">
                            Profile
                        </h3>

                        <!-- Profile Image -->
                        <div class="mb-3">
                            <img src="<?php echo htmlspecialchars($profileImage); ?>" 
                                 alt="profile" 
                                 class="rounded-circle shadow"
                                 width="130" height="130"
                                 style="object-fit: cover;">
                        </div>

                        <!-- Username -->
                        <h5 class="fw-semibold mb-1">
                            <?php echo htmlspecialchars($username); ?>
                        </h5>

                        <!-- Role -->
                        <p class="text-muted fs-6 mb-3">
                            Role: <?php echo htmlspecialchars($role); ?>
                        </p>

                        <p class="text-muted fs-6 mb-3">
                            Welcome to your account
                        </p>

                        <!-- Buttons -->
                        <div class="d-grid gap-2">
                            <a href="../Controllers/AdminUserEdit.php" class="btn btn-primary text-capitalize rounded-pill">Edit Profile</a>
                            <a href="../Controllers/AdminUserDelete.php" class="btn btn-warning text-capitalize rounded-pill">Delete acc</a>
                            <a href="../homePage.php" class="btn btn-outline-danger text-capitalize rounded-pill">Back to Home</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
