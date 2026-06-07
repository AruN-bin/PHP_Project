<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/php_project/app/_content/assat/stylesheet.css">
    <title>Carousel</title>
</head>

<body>
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="carousel-bg slide-1"></div>

                <div class="container">
                    <div class="carousel-caption text-start">
                        <h1>Build Modern Websites</h1>
                        <p>Clean, fast and responsive UI with Bootstrap 5.</p>
                        <a class="btn btn-primary btn-lg" href="#">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="carousel-bg slide-2"></div>

                <div class="container">
                    <div class="carousel-caption">
                        <h1>Powerful UI Components</h1>
                        <p>Reusable sections with professional design system.</p>
                        <a class="btn btn-outline-light btn-lg" href="#">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="carousel-bg slide-3"></div>

                <div class="container">
                    <div class="carousel-caption text-end">
                        <h1>Scale Your Project</h1>
                        <p>Modular PHP + Bootstrap architecture for growth.</p>
                        <a class="btn btn-success btn-lg" href="#">Explore</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</body>

</html>