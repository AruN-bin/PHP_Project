<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/php_project/app/assat/style.css">

    <title>Sign Up</title>
</head>

<body id="signup-body">

    <main id="main-signup">

        <form action="/php_project/app/process/signup_process.php" method="POST">

            <!-- Logo -->
            <img id="img-reg" class="img-fluid d-block mb-3" src="/php_project/app/assat/image/w-removebg.png" alt="logo">

            <!-- Heading -->
            <h1 class="mb-3 fw-bold text-light text-center">SIGN UP</h1>

            <!-- First & Last Name -->
            <div class="row g-2 mb-3">
                <div class="col">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="firstName" placeholder="First Name" name="first_name" required>
                        <label for="firstName">First Name</label>
                    </div>
                </div>
                <div class="col">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="lastName" placeholder="Last Name" name="last_name">
                        <label for="lastName">Last Name (optional)</label>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" placeholder="name@example.com" name="email_ID" required>
                <label for="email">Email address</label>
            </div>

            <!-- Password -->
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
                <label for="password">Password</label>
            </div>

            <!-- Gender -->
            <div class="mb-3 text-light">
                <label class="form-label">Gender</label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" required>
                        <label class="form-check-label" for="male">Male</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                        <label class="form-check-label" for="female">Female</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
                        <label class="form-check-label" for="other">Other</label>
                    </div>
                </div>
            </div>

            <!-- Mobile Number -->
            <div class="form-floating mb-4">
                <input type="tel" class="form-control" id="mobile" placeholder="Mobile Number" name="mobile_no" pattern="[0-9]{10}" required>
                <label for="mobile">Mobile Number</label>
            </div>

            <!-- Submit -->
            <button class="btn btn-primary w-100 py-2 fw-bold" type="submit" value="send data" name="signup">
                REGISTER
            </button>

            <!-- Login link -->
            <p class="mt-3 text-light text-center">
                Already have an account?
                <a href="/php_project/app/View/_login.php" class="text-decoration-none text-info">Log in</a>
            </p>

            <!-- Footer -->
            <p class="text-light text-center mb-0">&copy; 2026–2027</p>

        </form>

    </main>

</body>

</html>