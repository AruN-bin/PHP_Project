<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/php_project/app/assat/style.css">

    <title>Login</title>
</head>

<body id="login-body">

    <main id="main-login">

        <form action="/php_project/app/process/login_process.php" method="POST">

            <!-- Logo -->
            <img id="logo" src="/php_project/app/assat/image/w-removebg.png" alt="Logo" class="mb-3">

            <!-- Title -->
            <h1 class="text-light text-center mb-4">LOG IN</h1>

            <!-- Email -->
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email" required>
                <label for="email">Email address</label>
            </div>

            <!-- Password -->
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
                <label for="password">Password</label>
            </div>

            <!-- Remember -->
            <div class="form-check text-light mb-3">
                <input class="form-check-input" type="checkbox" id="remember">
                <label class="form-check-label" for="remember">
                    Remember me
                </label>
            </div>

            <!-- Button -->
            <button class="btn btn-primary w-100 py-2 fw-bold" type="submit">
                LOG IN
            </button>

            <!-- Link -->
            <p class="mt-3 text-light text-center">
                New user?
                <a href="/php_project/app/View/_register.php">Create an account</a>
            </p>

            <p class="text-light text-center mb-0">&copy; 2026–2027</p>

        </form>

    </main>

</body>

</html>