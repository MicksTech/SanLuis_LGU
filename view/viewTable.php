<?php
session_start();
include_once __DIR__ . '/../Controllers/Connection/db_conn.php';

if (!isset($conn)) {
    die('Database connection not found.');
}
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Scholar</title>

    <link rel="stylesheet" href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">

    <style>
    /* Optional: search input styling inside header */
    #searchInput {
        width: 200px;
    }
    </style>
</head>

<body class="min-vh-100"
    style="background-image: url(../Asset/img/Bg.jpg); background-position: center; background-repeat: no-repeat; background-size: cover;">

    <!-- Header start -->
    <header class="bg-light d-flex justify-content-between align-items-center px-4 py-2 sticky-top shadow">
        <a href="#" class="text-decoration-none fw-bold text-dark">San Luis LGU</a>

        <!-- Desktop nav -->
        <ul class="d-none d-md-flex gap-3 list-unstyled mb-0 align-items-center">
            <li><a href="../homePage.php" class="text-decoration-none text-dark fw-medium">Home</a></li>
            <li><a href="#" class="text-decoration-none text-dark fw-medium">View Scholar</a></li>
            <li>
                <input type="text" id="searchInput" class="form-control form-control-sm"
                    placeholder="Search Scholar...">
            </li>
        </ul>

        <!-- Mobile toggle -->
        <button class="border d-md-none btn btn-light">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Mobile menu -->
        <ul
            class="d-none d-md-none flex-column list-unstyled gap-3 text-center position-absolute top-100 start-0 w-100 bg-light p-3 shadow">
            <li><a href="../homePage.php" class="text-decoration-none text-dark fw-medium">Home</a></li>
            <li><a href="#" class="text-decoration-none text-dark fw-medium">View Scholar</a></li>
            <li>
                <input type="text" id="searchInputMobile" class="form-control form-control-sm"
                    placeholder="Search Scholar...">
            </li>
        </ul>

        <a class="text-decoration-none btn btn-primary fw-medium text-uppercase" href="../scholar/ScholarRegister.php">
            Register Scholar
        </a>
    </header>
    <!-- Header end -->

    <!-- Table Section -->
    <div class="container mt-5">
        <div class="table-responsive shadow rounded bg-white p-3">
            <table class="table table-striped table-hover table-bordered align-middle" id="scholarTable">
                <thead class="table-dark">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year Level</th>
                        <th>Semester</th>
                        <th class="text-center">Option</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
            $sql = "SELECT * FROM table_lgu";
            $result = $conn->query($sql);
            if (!$result) {
                die('Invalid query: ' . $conn->error);
            }
            while ($row = $result->fetch_assoc()) {
                echo '
                <tr>
                    <th scope="row">' . $row['id'] . '</th>
                    <td>' . $row['name'] . '</td>
                    <td>' . $row['address'] . '</td>
                    <td>' . $row['email'] . '</td>
                    <td>' . $row['course'] . '</td>
                    <td>' . $row['year_level'] . '</td>
                    <td>' . $row['sem'] . '</td>
                    <td class="text-center">
                        <a href="../Controllers/option/ViewScholar.php?id=' . $row['id'] . '" class="text-warning me-2"><i class="fas fa-eye"></i></a>
                        <a href="../Controllers/option/EditScholar.php?id=' . $row['id'] . '" class="text-success me-2"><i class="fas fa-pen"></i></a>
                        <a href="../Controllers/option/DeleteScholar.php?id=' . $row['id'] . '" class="text-danger" onclick="return confirm(\'Are you sure?\')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>';
            }
            ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Mobile menu toggle
    const navToggle = document.querySelector('header > button');
    const navMenu = document.querySelector('header ul.d-md-none');
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('d-none');
    });

    // Live search for desktop
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#scholarTable tbody tr');
        rows.forEach(row => {
            const name = row.children[1].textContent.toLowerCase();
            const email = row.children[3].textContent.toLowerCase();
            row.style.display = (name.includes(filter) || email.includes(filter)) ? '' : 'none';
        });
    });

    // Live search for mobile
    const searchInputMobile = document.getElementById('searchInputMobile');
    searchInputMobile.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#scholarTable tbody tr');
        rows.forEach(row => {
            const name = row.children[1].textContent.toLowerCase();
            const email = row.children[3].textContent.toLowerCase();
            row.style.display = (name.includes(filter) || email.includes(filter)) ? '' : 'none';
        });
    });
    </script>

</body>

</html>