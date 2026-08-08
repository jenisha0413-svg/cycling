<?php
session_start();
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = trim($_POST['firstname']);
    $surname = trim($_POST['surname']);
    $email = trim($_POST['email']);
    $terms = isset($_POST['terms']) ? 1 : 0;

    if (empty($firstname) || empty($surname) || empty($email)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($terms == 0) {
        $error = "You must accept the terms and conditions.";
    } else {
        $stmt = $conn->prepare("INSERT INTO interest (firstname, surname, email, terms) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $firstname, $surname, $email, $terms);
        $stmt->execute();
        $success = "Thank you! Your interest has been registered.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Interest - Cit-E Cycling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light site-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html"><i class="bi bi-bicycle"></i> Cit-E Cycling</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html"><i class="bi bi-house"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="register_form.html"><i class="bi bi-person-plus"></i> Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin_login.html"><i class="bi bi-shield-lock"></i> Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 550px;">
        <div class="page-header mb-4 text-center">
            <h1><i class="bi bi-person-plus"></i> Register Your Interest</h1>
            <p class="text-muted">Sign up to be notified about future Cit-E Cycling events</p>
        </div>

        <?php if (isset($error)) echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> $error</div>"; ?>
        <?php if (isset($success)): ?>
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">Registration Successful!</h3>
                    <p class="text-muted mb-4"><?php echo $success; ?></p>
                    <a href="index.html" class="btn btn-primary"><i class="bi bi-house"></i> Back to Home</a>
                </div>
            </div>
        <?php else: ?>
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="register.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person"></i> Firstname</label>
                            <input type="text" name="firstname" class="form-control" placeholder="Enter your first name"
                                   value="<?php echo isset($firstname) ? htmlspecialchars($firstname) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person"></i> Surname</label>
                            <input type="text" name="surname" class="form-control" placeholder="Enter your surname"
                                   value="<?php echo isset($surname) ? htmlspecialchars($surname) : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email address"
                                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                        </div>
                        <div class="mb-4 form-check">
                            <input type="checkbox" name="terms" value="1" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">I accept the terms and conditions</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-circle"></i> Register Interest</button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="index.html" class="btn btn-link"><i class="bi bi-arrow-left"></i> Back to Home</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
