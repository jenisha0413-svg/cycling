<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cit-E Cycling</title>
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
                    <li class="nav-item"><a class="nav-link active" href="admin_menu.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_form.php"><i class="bi bi-search"></i> Search</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_participants_edit_delete.php"><i class="bi bi-people"></i> Participants</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="page-header mb-4">
            <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
            <p class="text-muted">Manage participants, search data, and update scores</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="search_form.php" class="text-decoration-none">
                    <div class="card h-100 menu-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-search fs-1 mb-3" style="color: #2563eb;"></i>
                            <h5 class="card-title">Search</h5>
                            <p class="card-text text-muted">Find participants by name or clubs by name</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="view_participants_edit_delete.php" class="text-decoration-none">
                    <div class="card h-100 menu-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-people fs-1 mb-3" style="color: #16a34a;"></i>
                            <h5 class="card-title">Participants</h5>
                            <p class="card-text text-muted">View, edit scores, or remove participants</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="logout.php" class="text-decoration-none">
                    <div class="card h-100 menu-card">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-box-arrow-right fs-1 mb-3" style="color: #dc2626;"></i>
                            <h5 class="card-title">Logout</h5>
                            <p class="card-text text-muted">Sign out of the admin area</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
