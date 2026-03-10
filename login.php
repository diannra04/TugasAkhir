<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit;
}

$rememberedUsername = isset($_COOKIE['remembered_username']) ? htmlspecialchars($_COOKIE['remembered_username']) : '';
$errorMessage = '';
$successMessage = '';

if (isset($_GET['error'])) {
    $errorMessage = 'Username atau password salah. Silakan coba lagi.';
}

if (isset($_GET['message'])) {
    $successMessage = htmlspecialchars($_GET['message']);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Flatshez</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
    <style>
        body.login-bg {
            background: linear-gradient(150deg, #ffd6e7 0%, #f6d4df 40%, #f5c8d5 100%);
            min-height: 100vh;
        }
        .login-card {
            border: 2px solid #ffc7db;
            background-color: #ffe8f1;
        }
        .login-card .card-body {
            background: rgba(255, 255, 255, 0.85);
        }
        .login-logo {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #951a57;
            margin-bottom: 15px;
        }
        .login-logo-sub {
            color: #4b1f3e;
            font-size: 0.85rem;
        }
        .btn-login {
            background-color: #951a57;
            border-color: #8b1953;
            color: #fff;
        }
        .btn-login:hover {
            background-color: #7b1447;
            border-color: #6c123d;
            color: #fff;
        }
    </style>
</head>
<body class="login-bg">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm login-card">
                    <div class="card-body">
                        <div class="text-center">
                            <div class="login-logo">FLATSHEZ</div>
                            <div class="login-logo-sub">Flatshoes Wanita | Dashboard</div>
                        </div>
                        <h3 class="card-title mb-4 text-center" style="color: #651849;">Login</h3>

                        <?php if ($errorMessage !== '') : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $errorMessage ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if ($successMessage !== '') : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $successMessage ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="controller/proses_login.php" novalidate>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="<?= $rememberedUsername ?>" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember" <?= ($rememberedUsername !== '' ? 'checked' : '') ?>>
                                <label class="form-check-label" for="remember">Remember Me</label>
                            </div>
                            <button type="submit" class="btn btn-login w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
