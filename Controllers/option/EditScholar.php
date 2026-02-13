<?php 
session_start();
include_once __DIR__ . "/../../Controllers/Connection/db_conn.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM table_lgu WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
}

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $course = $_POST['course'];
        $year_level = $_POST['year_level'];
        $sem = $_POST['sem'];

        $updateQuery = "UPDATE table_lgu SET name=?, address=?, email=?, course=?, year_level=?, sem=? 
            WHERE id=?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param('sssssss', $id, $name, $address, $email, $course, $year_level, $sem);

        $stmt->execute();

        header("Location: /../../view/viewTable.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/../../bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <title>Update Scholar</title>
</head>
<body class="bg-primary">
    <div class="container py-5">
        <form method="POST" class="bg-white p-4 rounded shadow">
            <h4 class="mb-3">Update Scholar</h4>

            <div class="mb-3">
                <label for="id" class="form-label">Id</label>
                <input type="text" name="id" id="id" class="form-control" value="<?= htmlspecialchars($id ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($name ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <select name="address" id="address" class="form-control form-control-sm">
                    <option value="" disabled <?= empty($address) ? 'selected' : '' ?>>--Select Address--</option>
                    <?php 
                    $addresses = ["Abiacao", "Bagong Tubig", "Balagtasin", "Balite", "Banoyo", "Boboy", "Bonli", "Calumpang", "Calumpang East", "Dulangan", "Durungao", "Locloc", "Luya", "Mahabang Parang", "Manggahan", "Muzon", "San Antonio", "San Isidro", "San Jose", "San Martin", "Santa Monica", "Taliba", "Talon", "Tejero", "Tungal", "Poblacion"];
                    foreach ($addresses as $addr): ?>
                        <option value="<?= htmlspecialchars($addr); ?>" <?= ($address ?? '') === $addr ? 'selected' : '' ?>>
                            <?= htmlspecialchars($addr); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" id="email" class="form-control" value="<?= htmlspecialchars($email ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label for="course" class="form-label">Course</label>
                <select name="course" id="course" class="form-control form-control-sm">
                    <option value="" disabled <?= empty($course) ? 'selected' : '' ?>>--Select Your Course--</option>
                    <?php 
                    $courses = ["BS in Administration
                                major in Marketing Management", "BS in Administration
                                major in Financial Management", "BS in Hospitality Managament", "BS in Tourism Managamen", 
                                "BS in Custom Administration", "BS in Psychology", 
                                "BS in Information Technology", "BS in Computer Science", "Bachelor of Elementary Education", 
                                "BSED major Mathematics", "BSED major English", "BSED major Social Studies", "Bachelor of Culture and Arts
                                Education", "Bachelor of Physical Education", "Bachelor of Techology Livelihood
                                Education",
                                 "BS Criminology", "Maritime Hospitality Services"];
                    foreach ($courses as $cour): ?>
                        <option value="<?= htmlspecialchars($cour); ?>" <?= ($address ?? '') === $cour ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cour); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="year_level" class="form-label">Year Level</label>
                <select name="address" id="address" class="form-control form-control-sm">
                    <option value="" disabled <?= empty($year_level) ? 'selected' : '' ?>>--Select Your year level--</option>
                    <?php 
                    $year_leveles = ['1', '2', '3', '4'];
                    foreach ($year_leveles as $year): ?>
                        <option value="<?= htmlspecialchars($year); ?>" <?= ($year_level ?? '') === $year ? 'selected' : '' ?>>
                            <?= htmlspecialchars($year); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <div class="mb-3">
                <label for="sem" class="form-label">Semester</label>
                <select name="address" id="address" class="form-control form-control-sm">
                    <option value="" disabled <?= empty($sem) ? 'selected' : '' ?>>--Select Semester--</option>
                    <?php 
                    $sems = ['1 Semester', '2 Semester'];
                    foreach ($sems as $sem): ?>
                        <option value="<?= htmlspecialchars($sem); ?>" <?= ($sem ?? '') === $sem ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sem); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/view/viewTable.php">back to table</a>
        </form>
    </div>
</body>
</html>
