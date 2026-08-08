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
    <title>Search - Cit-E Cycling</title>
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
                    <li class="nav-item"><a class="nav-link" href="admin_menu.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="search_form.php"><i class="bi bi-search"></i> Search</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_participants_edit_delete.php"><i class="bi bi-people"></i> Participants</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="page-header mb-4">
            <h1><i class="bi bi-search"></i> Search</h1>
            <p class="text-muted">Find participants by name or clubs by name</p>
        </div>
        <a href="admin_menu.php" class="btn btn-outline-secondary mb-4"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-person"></i> Search for a Participant</div>
                    <div class="card-body">
                        <form action="search_result.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Firstname or Surname</label>
                                <input type="text" name="search" class="form-control" placeholder="e.g. John or Smith" required>
                            </div>
                            <input type="hidden" name="type" value="participant">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search Participants</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-people"></i> Search for a Club</div>
                    <div class="card-body">
                        <form action="search_result.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Club Name</label>
                                <input type="text" name="search" class="form-control" placeholder="e.g. Roker Rollers" required>
                            </div>
                            <input type="hidden" name="type" value="club">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search Clubs</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
