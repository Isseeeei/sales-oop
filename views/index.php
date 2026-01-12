<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="bg-light">
<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="w-25">

        <!-- Title -->
        <h1 class="text-center text-primary fw-bold mb-4">
                   <!-- insert icon -->
            LOGIN <i class="fa-solid fa-arrow-right-to-bracket"></i>
        </h1>
        <!-- Form -->
        <form action="../actions/login.php" method="post">

            <div class="mb-3 d-flex align-items-center">
                <label class="me-2 text-secondary">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <div class="mb-4 d-flex align-items-center">
                <label class="me-2 text-secondary">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>
        </form>
        <!-- Create account -->
        <div class="text-center mt-3">
            <a href="register.php" class="btn btn-danger btn-sm">
                Create an Account
            </a>
        </div>
    </div>
</div>
</body>
</html>
