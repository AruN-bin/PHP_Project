<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/php_project/app/assat/cover.css">
    <title>Welcome</title>
</head>

<body class="d-flex flex-column min-vh-100 text-white">
    <div id="page-loader">
        <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>

        <div class="spinner-grow text-info mt-3" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- NAVBAR -->
    <header class="container-fluid border-bottom bg-dark">
        <div class="d-flex flex-wrap align-items-center justify-content-between py-3 px-4">

            <div class="d-flex align-items-center gap-2">
                <img class="logo" src="/php_project/app/assat/image/w-removebg.png" alt="W&C-logo">
                <h3 class="m-0">Wayes & Co</h3>
            </div>

            <ul class="nav">
                <li><a href="#" class="nav-link text-white">Services</a></li>
                <li><a href="#" class="nav-link text-white">Contact</a></li>
                <li><a href="#" class="nav-link text-white">About</a></li>
            </ul>

            <div>
                <a href="/php_project/app/View/_login.php" class="btn btn-outline-light nav-link-btn">Login</a>
                <a href="/php_project/app/View/_register.php" class="btn btn-outline-primary nav-link-btn">Sign-up</a>
            </div>

        </div>
    </header>

    <!-- HERO / COVER -->
    <main class="flex-grow-1 d-flex align-items-center text-center hero">
        <div class="container">

            <h1 class="display-3 fw-bold">Welcome to Wayen's</h1>

            <p class="lead mt-3">
                Expend your business in online. Our organization always support for you.
            </p>

            <a href="#" class="btn btn-lg btn-light mt-4 fw-bold">
                Know About Us!!
            </a>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="text-center py-3 bg-dark">
        <small>© 2026 Your Project</small>
    </footer>

</body>
<script src="/php_project/app/View/js/action.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

</html>