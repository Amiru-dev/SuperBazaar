<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuperBazaar</title>
    <link rel="icon" href="assets/img/logo.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar with Logo -->

    <div class="b1 flex-grow-1 d-flex flex-column">
        <div class="b2 col-12">
            <nav class="navbar background">

                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        <img src="assets/img/logo.svg" class="img-fluid" width="380" alt="Superbazaar Logo">

                    </a>
                </div>
            </nav>
        </div>
        <h1 class="h1">Welcome to SuperBazaar!</h1>
        <!-- Carousel -->
        <div class="b1 flex-grow-1 d-flex flex-column">
            <div class="b3 flex-grow-1 d-flex flex-column">
                <div class="d-none d-lg-block">
                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="assets/img/3.png" class="col-12 d-block poster-img-1" />
                                    <div class="carousel-caption d-none d-md-block poster-caption">
                                        <h5 class="poster-title"></h5>
                                        <p class="poster-txt"></p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/img/2.png" class="col-12 d-block poster-img-1" />
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/img/1.png" class="col-12 d-block poster-img-1" />
                                    <div class="carousel-caption d-none d-md-block poster-caption-1">
                                        <h5 class="poster-title"></h5>
                                        <p class="poster-txt"></p>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                </div>
                <!-- Carousel -->

                <!-- Main Content -->
                <div class="container mt-auto py-4">
                    <div class="row justify-content-center g-3 text-center">
                        <div class="col-12 col-sm-auto">
                            <a href="signUp.php" class="btn btn-primary btn-lg px-4">Sign Up</a>
                        </div>
                        <div class="col-12 col-sm-auto">
                            <a href="signIn.php" class="btn btn-outline-light btn-lg px-4">Already a user? Sign In</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- footer -->

    <footer class="bg-black py-3 text-center">
        <p class="text-white mb-0">&copy;2024 superbazaar.lk || All Rights Reserved.</p>
    </footer>

    <!--footer -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>