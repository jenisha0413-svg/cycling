<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}
include 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Participants - Cit-E Cycling</title>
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
                    <li class="nav-item"><a class="nav-link" href="search_form.php"><i class="bi bi-search"></i> Search</a></li>
                    <li class="nav-item"><a class="nav-link active" href="view_participants_edit_delete.php"><i class="bi bi-people"></i> Participants</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="page-header mb-4">
            <h1><i class="bi bi-people"></i> All Participants</h1>
            <p class="text-muted">View, edit scores, or delete participants</p>
        </div>
        <a href="admin_menu.php" class="btn btn-outline-secondary mb-4"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>

        <?php
        $result = $conn->query("
            SELECT p.*, c.name AS club_name 
            FROM participant p 
            LEFT JOIN club c ON p.club_id = c.id
            ORDER BY p.surname ASC
        ");

        if ($result->num_rows == 0) {
            echo "<div class='alert alert-info'><i class='bi bi-info-circle'></i> No participants found.</div>";
        } else {
            echo "<div class='table-responsive'>
                  <table class='table table-striped table-hover'>
                    <thead>
                        <tr>
                            <th><i class='bi bi-hash'></i> ID</th>
                            <th><i class='bi bi-person'></i> Firstname</th>
                            <th><i class='bi bi-person'></i> Surname</th>
                            <th><i class='bi bi-envelope'></i> Email</th>
                            <th><i class='bi bi-lightning-charge'></i> Power (W)</th>
                            <th><i class='bi bi-map'></i> Distance (KM)</th>
                            <th><i class='bi bi-people'></i> Club</th>
                            <th><i class='bi bi-gear'></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>";

            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>" . htmlspecialchars($row['firstname']) . "</td>
                        <td>" . htmlspecialchars($row['surname']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['power_output']) . "</td>
                        <td>" . htmlspecialchars($row['distance']) . "</td>
                        <td>" . htmlspecialchars($row['club_name']) . "</td>
                        <td>
                            <a href='edit_participant.php?id={$row['id']}' 
                               class='btn btn-warning btn-sm me-1'><i class='bi bi-pencil'></i> Edit</a>
                            <a href='delete.php?id={$row['id']}' 
                               class='btn btn-danger btn-sm'><i class='bi bi-trash'></i> Delete</a>
                        </td>
                      </tr>";
            }
            echo "</tbody></table></div>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
