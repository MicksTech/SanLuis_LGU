<?php
session_start();
require_once __DIR__ . '/../Connection/db_conn.php';

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: ../homePage.php');
    exit;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../homePage.php');
    exit;
}

// Fetch all users safely
$sql = "SELECT id, username, role FROM register";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$count = $result ? $result->num_rows : 0;
$message = $result ? "Users detected: $count" : "Error fetching users: " . $conn->error;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Account Register</title>

<link rel="stylesheet" href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
#searchInput { width: 200px; }
</style>
</head>
<body class="min-vh-100"
      style="background: url(../Asset/img/Bg.jpg) center/cover no-repeat;">

<!-- Header -->
<header class="bg-light d-flex justify-content-between align-items-center px-4 py-2 sticky-top shadow">
    <a href="#" class="text-decoration-none fw-bold text-dark">San Luis LGU</a>

    <!-- Desktop nav -->
    <ul class="d-none d-md-flex gap-3 list-unstyled mb-0 align-items-center">
        <li><a href="../homePage.php" target="_blank" class="text-decoration-none text-dark fw-medium">Home</a></li>
        <li><a href="viewTable.php" class="text-decoration-none text-dark fw-medium">View Scholar</a></li>
        <li>
            <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search Scholar...">
        </li>
        <li>
            <a href="?logout=1" class="btn btn-danger btn-sm">Logout</a>
        </li>
    </ul>

    <!-- Mobile toggle -->
    <button class="d-md-none btn btn-light" id="navToggle"><i class="fas fa-bars"></i></button>

    <!-- Mobile menu -->
    <ul id="mobileMenu"
        class="d-none d-md-none flex-column list-unstyled gap-3 text-center position-absolute top-100 start-0 w-100 bg-light p-3 shadow">
        <li><a href="../homePage.php" class="text-decoration-none text-dark fw-medium">Home</a></li>
        <li><a href="viewTable.php" class="text-decoration-none text-dark fw-medium">View Scholar</a></li>
        <li><a href="?logout=1" class="btn btn-danger btn-sm w-100">Logout</a></li>
        <li><input type="text" id="searchInputMobile" class="form-control form-control-sm" placeholder="Search Scholar..."></li>
    </ul>
</header>

<!-- Content -->
<div class="container mt-5">
    <p><?= htmlspecialchars($message) ?></p>

    <div class="table-responsive">
        <table id="scholarTable" class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Option</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['role']) ?></td>
                        <td>
                            <a href="#" class="text-danger delete-btn" data-id="<?= htmlspecialchars($row['id']) ?>">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mobile menu toggle
const navToggle = document.getElementById('navToggle');
const mobileMenu = document.getElementById('mobileMenu');
if (navToggle && mobileMenu) {
    navToggle.addEventListener('click', () => mobileMenu.classList.toggle('d-none'));
}

// Live search function
function setupSearch(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#scholarTable tbody tr');
        rows.forEach(row => {
            const username = row.children[1].textContent.toLowerCase();
            const role = row.children[2].textContent.toLowerCase();
            row.style.display = (username.includes(filter) || role.includes(filter)) ? '' : 'none';
        });
    });
}
setupSearch('searchInput');
setupSearch('searchInputMobile');

// Delete confirmation
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const id = this.dataset.id;
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = `../Controllers/Admindelete.php?id=${id}`;
            }
        });
    });
});
</script>

</body>
</html>
