<?php 
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: loginForm.php");
    exit;
}

if (!isset($_SESSION['username'])) {
    header('Location: ../homePage.php');
    exit;
}

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/css/bootstrap.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
</head>

<body>

    <!--Header Start-->
    <header class="bg-light d-flex justify-content-around align-items-center px-4 py-2 gap-2 sticky-top">
    
    <a href="#" class="text-decoration-none fw-bold text-dark">
        San Luis LGU
    </a>

    <nav>
        <ul class="d-none d-md-flex gap-4 list-unstyled mb-0">
            <li><a href="#home" class="text-decoration-none text-dark fw-medium">Home</a></li>
            <li><a href="#about" class="text-decoration-none text-dark fw-medium">About</a></li>
            <li><a href="./view/viewTable.php" class="text-decoration-none text-dark fw-medium">View Scholar</a></li>
            <li><a href="#footer" class="text-decoration-none text-dark fw-medium">Footer</a></li>
        </ul>
    </nav>

    <!-- Dropdown -->
    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="fas fa-user"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="?logout=1">Logout</a></li>
            <li><a class="dropdown-item" href="AdminUser/SeeProfileAdminUser.php">Settings</a></li>
        </ul>
    </div>

</header>

    <!--Header End-->

    <!-- MAIN SECTION -->
    <main>
        <!--Home Start-->
        <section id="home" class="min-vh-100 d-flex justify-content-center align-items-center position-relative"
            style="background-image: url(./Asset/img/Bg.jpg); background-position: center; background-repeat: no-repeat; background-size: cover;">

    <!-- Welcome Message -->
            <div class="position-absolute top-0 start-50 translate-middle-x mt-5 text-center text-decoration-underline">
                <h2 class="fw-bold">Welcome, <?php echo htmlspecialchars($username); ?></h2>
            </div>

    <!-- Main Section Text -->
            <div class="text-center text-dark bg-light bg-opacity-75 px-xl-5 py-4 rounded">
                <h3 class="text-uppercase fw-bold fs-2">San Luis Batangas LGU</h3>
                <p class="fw-medium">Explore to see LGU Scholar</p>
            </div>

    <!-- Follow Me Button -->
            <div class="position-absolute bottom-50 mb-5">
                <a href="#footer"
            class="text-decoration-none text-light px-4 py-2 bg-primary d-inline-block rounded text-uppercase">Follow me</a>
            </div>
        </section>

        <!--Home End-->

        <!--About Start-->
        <section id="about"
            class="bg-white min-vh-100 d-flex flex-column justify-content-center align-items-center p-5">
            <h3 class="text-center text-uppercase fw-bold mb-4">About</h3>
            <div class="d-flex flex-column flex-md-row justify-content-around align-items-center w-100">

                <!-- Carousel -->
                <div id="aboutCarousel" class="carousel slide w-50 mb-3 mb-md-0" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="./Asset/img/Bg.jpg" class="d-block w-100 img-fluid" alt="Slide 1">
                        </div>
                        <div class="carousel-item">
                            <img src="./Asset/img/Ach.jpg" class="d-block w-100 img-fluid" alt="Slide 2">
                        </div>
                        <div class="carousel-item">
                            <img src="./Asset/img/give.jpg" class="d-block w-100 img-fluid" alt="Slide 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#aboutCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#aboutCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

                <!-- About Text -->
                <div class="d-flex flex-column ms-md-4 text-center text-md-start">
                    <p>This San Luis LGU shows you the LGU Scholar, so let's explore.
                        We aim to provide information about scholarship opportunities
                        and programs available to the residents of San Luis.
                    </p>
                    <a href="#" class="btn btn-primary text-light w-25 w-md-auto text-uppercase fw-medium">Explore</a>
                </div>

            </div>
        </section>
        <!--About End-->

        <!--Footer start-->
        <footer id="footer" class="bg-dark text-white py-5">
            <div class="container">
                <div class="row g-4">

                    <!-- About / Description -->
                    <div class="col-md-4 text-center text-md-start">
                        <h4 class="mb-3">San Luis LGU</h4>
                        <p>This San Luis LGU shows you the LGU Scholar. We aim to provide information about scholarship
                            opportunities and programs available to the residents of San Luis.</p>
                    </div>

                    <!-- Navigation Links -->
                    <div class="col-md-4 text-center">
                        <h5 class="mb-3">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="#home" class="text-white text-decoration-none d-block mb-1">Home</a></li>
                            <li><a href="#about" class="text-white text-decoration-none d-block mb-1">About</a></li>
                            <li><a href="#register" class="text-white text-decoration-none d-block mb-1">View
                                    Scholar</a></li>
                            <li><a href="#footer" class="text-white text-decoration-none d-block mb-1">Footer</a></li>
                        </ul>
                    </div>

                    <!-- Social Media Links -->
                    <div class="col-md-4 text-center text-md-end">
                        <h5 class="mb-3">Follow Us</h5>
                        <div class="d-flex justify-content-center justify-content-md-end gap-3">
                            <a href="#"><img src="./Asset/icon/facebook_.png" alt="Facebook" width="30"></a>
                            <a href="#"><img src="./Asset/icon/youtube.png" alt="YouTube" width="30"></a>
                            <a href="#"><img src="./Asset/icon/instagram.png" alt="Instagram" width="30"></a>
                        </div>
                    </div>

                </div>

                <!-- Footer Bottom -->
                <div class="text-center mt-4 border-top border-secondary pt-3">
                    <p class="mb-0">&copy; <span id="currentDate"></span> San Luis LGU. All rights reserved.</p>
                </div>
            </div>
        </footer>
        <!--Footer End-->
    </main>

    <script src="./bootstrap-5.0.2-dist/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script src="./Asset/js/home.js"></script>
</body>

</html>