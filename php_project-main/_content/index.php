<?php $title = "Services"; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <?php require $_SERVER['DOCUMENT_ROOT'] . '/php_project/app/_content/_fun/_header.php'; ?>
</head>

<body>

    <header>
        <?php require $_SERVER['DOCUMENT_ROOT'] . '/php_project/app/_content/_fun/_navbar.php'; ?>
    </header>

    <main>

        <section id="carousel">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/php_project/app/_content/_fun/_carousel.php'; ?>
        </section>

        <section id="marketing" class="container">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/php_project/app/_content/_fun/_marketing.php'; ?>
        </section>

        <section id="featurettes" class="container">
            <?php require $_SERVER['DOCUMENT_ROOT'] . '/php_project/app/_content/_fun/_featurettes.php'; ?>
        </section>

    </main>

    <footer>

        <?php require $_SERVER['DOCUMENT_ROOT'] . '/php_project/app/_content/_fun/_footer.php'; ?>
    </footer>

</body>

</html>