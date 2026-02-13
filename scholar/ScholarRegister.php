<?php 
session_start();
include_once __DIR__ . "/../Controllers/Connection/db_conn.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    $sem = trim($_POST['sem'] ?? '');

    // Check for empty fields
    if (empty($id) || empty($name) || empty($address) || empty($email) || empty($course) || empty($year_level) || empty($sem)) {
        header('Location: ScholarRegister.php?error=empty');
        exit;
    }

    $sql = "INSERT INTO table_lgu (id, name, address, email, course, year_level, sem) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param('sssssss', $id, $name, $address, $email, $course, $year_level, $sem);

    if ($stmt->execute()) {
        header('Location: ../view/viewTable.php?success=1');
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
    <title>Scholar Register</title>
    <link rel="stylesheet" href="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
</head>

<body class="min-vh-100"
    style="background-image: url(../Asset/img/Bg.jpg); background-position: center; background-repeat: no-repeat; background-size: cover;">
    <header class="bg-light d-flex justify-content-around align-items-center px-4 py-2 gap-2 sticky-top">
        <a href="#" class="text-decoration-none fw-bold text-dark">
            San Luis LGU
        </a>

        <nav>
            <ul class="d-none d-md-flex gap-4 list-unstyled mb-0">
                <li><a href="#home" class="text-decoration-none text-dark fw-medium">Home</a></li>
                <li><a href="#about" class="text-decoration-none text-dark fw-medium">About</a></li>
                <li><a href="./view/viweTable.php" class="text-decoration-none text-dark fw-medium">View Scholar</a>
                </li>
                <li><a href="#footer" class="text-decoration-none text-dark fw-medium">Footer</a></li>
            </ul>
        </nav>
        <a href="../view/viewTable.php" class="text-decoration-none fs-3 text-success">
            <i class="fas fa-door-open"></i>
        </a>


        <button class="border d-md-none">
            <i class="fas fa-bars"></i>
        </button>
        <ul
            class="d-none d-md-none flex-column list-unstyled gap-5 text-center position-absolute top-100 start-0 w-100 bg-light p-3">
            <li><a href="#home" class="text-decoration-none text-dark fw-medium">Home</a></li>
            <li><a href="#about" class="text-decoration-none text-dark fw-medium">About</a></li>
            <li><a href="./view/viweTable.php" class="text-decoration-none text-dark fw-medium">View Scholar</a>
            </li>
            <li><a href="#footer" class="text-decoration-none text-dark fw-medium">Footer</a></li>
        </ul>
    </header>

    <main>
        <div class="min-vh-100 w-100 d-flex justify-content-around align-content-center gap-3">
            <div class="bg-light my-auto p-3 gap-3 rounded shadow-lg">
                <form method="post">
                    <h3 class="text-uppercase fw-bold text-center">Register Scholar</h3>
                    <div>
                        <label for="id">Id</label>
                        <input type="text" name="id" class="form-control form-control-sm">
                    </div>
                    <div class="mb-0">
                        <label for="lastname">Full name</label>
                        <input type="text" name="name" class="form-control form-control-sm">
                    </div>
                    <div>
                        <label for="address">Address</label>
                        <select name="address" id="address" class="form-control form-control-sm">
                            <option value="" disabled selected>--Select Address--</option>
                            <option value="Abiacao">Abiacao</option>
                            <option value="Bagong Tubig">Bagong Tubig</option>
                            <option value="Balagtasin">Balagtasin</option>
                            <option value="Balite">Balite</option>
                            <option value="Banoyo">Banoyo</option>
                            <option value="Boboy">Boboy</option>
                            <option value="Bonli">Bonli</option>
                            <option value="Calumpang">Calumpang</option>
                            <option value="Calumpang East">Calumpang East</option>
                            <option value="Dulangan">Dulangan</option>
                            <option value="Durungao">Durungao</option>
                            <option value="Locloc">Locloc</option>
                            <option value="Luya">Luya</option>
                            <option value="Mahabang Parang">Mahabang Parang</option>
                            <option value="Manggahan">Manggahan</option>
                            <option value="Muzon">Muzon</option>
                            <option value="San Antonio">San Antonio</option>
                            <option value="San Isidro">San Isidro</option>
                            <option value="San Jose">San Jose</option>
                            <option value="San Martin">San Martin</option>
                            <option value="Santa Monica">Santa Monica</option>
                            <option value="Taliba">Taliba</option>
                            <option value="Talon">Talon</option>
                            <option value="Tejero">Tejero</option>
                            <option value="Tungal">Tungal</option>
                            <option value="Poblacion">Poblacion</option>
                        </select>
                    </div>
                    <div clas>
                        <label for="email">Email:</label>
                        <input type="text" name="email" class="form-control form-control-sm">
                    </div>
                    <div clas>
                        <label for="course">Course</label>
                        <select name="course" id="course" class="form-control form-control-sm">
                            <option value="" disabled selected>--Select Course--</option>
                            <option value="BS in Administration major in Marketing Management">BS in Administration
                                major in Marketing Management</option>
                            <option value="BS in Administration major in Financial Management">BS in Administration
                                major in Financial Management</option>
                            <option value="BS in Hospitality Managament">BS in Hospitality Managament</option>
                            <option value="BS in Tourism Managament">BS in Tourism Managament</option>
                            <option value="BS in Custom Administration">BS in Custom Administration</option>
                            <option value="BS in Psychology">BS in Psychology</option>
                            <option value="BS in Information Technology">BS in Information Technology</option>
                            <option value="BS in Computer Science">BS in Computer Science</option>
                            <option value="Bachelor of Elementary Education">Bachelor of Elementary Education</option>
                            <option value="BSED major Mathematics">BSED major Mathematics</option>
                            <option value="BSED major English">BSED major English</option>
                            <option value="BSED major Social Studies">BSED major Social Studies</option>
                            <option value="Bachelor of Culture and Arts Education">Bachelor of Culture and Arts
                                Education</option>
                            <option value="Bachelor of Physical Education">Bachelor of Physical Education</option>
                            <option value="Bachelor of Techology Livelihood Education">Bachelor of Techology Livelihood
                                Education</option>
                            <option value="BS Criminology">BS Criminology</option>
                            <option value="Maritime Hospitality Services">Maritime Hospitality Services</option>
                        </select>
                    </div>
                    <div clas>
                        <label for="year_level">Year Level</label>
                        <select name="year_level" id="year_level" class="form-control form-control-sm">
                            <option value="" disabled selected>--Select Year Level</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                    <div clas>
                        <label for="sem">Semester</label>
                        <select name="sem" id="sem" class="form-control form-control-sm">
                            <option value="" disabled selected>--Select Year Semester</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                        </select>
                    </div>

                    <button class="btn btn-primary mt-3 w-100 text-uppercase fw-medium
                    ">
                        register scholar
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script src="../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/js/bootstrap.min.js"></script>
    <script>
    const navToggle = document.querySelector('header button');
    const navMenu = document.querySelector("header ul.d-md-none");

    navToggle.addEventListener('click', function() {
        navMenu.classList.toggle('d-none');
    });
    </script>
</body>

</html>