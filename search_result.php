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
    <title>Search Results - Cit-E Cycling</title>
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
            <h1><i class="bi bi-search"></i> Search Results</h1>
            <p class="text-muted">Results for your search query</p>
        </div>
        <a href="search_form.php" class="btn btn-outline-secondary mb-4"><i class="bi bi-arrow-left"></i> Back to Search</a>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $search = trim($_POST['search']);
            $type = $_POST['type'];

            if (empty($search)) {
                echo "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle'></i> Please enter a search term.</div>";
            }
            elseif ($type == 'participant') {
                $searchTerm = "%" . $search . "%";
                $stmt = $conn->prepare("
                    SELECT p.*, c.name AS club_name 
                    FROM participant p 
                    LEFT JOIN club c ON p.club_id = c.id 
                    WHERE p.firstname LIKE ? OR p.surname LIKE ?
                ");
                $stmt->bind_param("ss", $searchTerm, $searchTerm);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows == 0) {
                    echo "<div class='alert alert-info'><i class='bi bi-info-circle'></i> No participants found matching '<strong>" . htmlspecialchars($search) . "</strong>'.</div>";
                } else {
                    echo "<h2 class='mb-3'>Participants matching '" . htmlspecialchars($search) . "'</h2>";
                    echo "<div class='table-responsive'>";
                    echo "<table class='table table-striped table-hover'>
                            <thead>
                                <tr>
                                    <th><i class='bi bi-hash'></i> ID</th>
                                    <th><i class='bi bi-person'></i> Firstname</th>
                                    <th><i class='bi bi-person'></i> Surname</th>
                                    <th><i class='bi bi-envelope'></i> Email</th>
                                    <th><i class='bi bi-lightning-charge'></i> Power (W)</th>
                                    <th><i class='bi bi-map'></i> Distance (KM)</th>
                                    <th><i class='bi bi-people'></i> Club</th>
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
                              </tr>";
                    }
                    echo "</tbody></table></div>";
                }
            }
            elseif ($type == 'club') {
                $searchTerm = "%" . $search . "%";
                $stmtClub = $conn->prepare("SELECT * FROM club WHERE name LIKE ?");
                $stmtClub->bind_param("s", $searchTerm);
                $stmtClub->execute();
                $clubResult = $stmtClub->get_result();

                if ($clubResult->num_rows == 0) {
                    echo "<div class='alert alert-info'><i class='bi bi-info-circle'></i> No clubs found matching '<strong>" . htmlspecialchars($search) . "</strong>'.</div>";
                } else {
                    while ($club = $clubResult->fetch_assoc()) {
                        echo "<div class='card mb-4'>
                                <div class='card-header'>
                                    <i class='bi bi-people-fill'></i> " . htmlspecialchars($club['name']) . " &mdash; " . htmlspecialchars($club['location']) . "
                                </div>
                                <div class='card-body'>";

                        $stmtPart = $conn->prepare("SELECT * FROM participant WHERE club_id = ?");
                        $stmtPart->bind_param("i", $club['id']);
                        $stmtPart->execute();
                        $partResult = $stmtPart->get_result();

                        $stmtStats = $conn->prepare("
                            SELECT 
                                COALESCE(SUM(power_output), 0) AS total_power,
                                COALESCE(AVG(power_output), 0) AS avg_power,
                                COALESCE(SUM(distance), 0) AS total_distance,
                                COALESCE(AVG(distance), 0) AS avg_distance
                            FROM participant 
                            WHERE club_id = ?
                        ");
                        $stmtStats->bind_param("i", $club['id']);
                        $stmtStats->execute();
                        $stats = $stmtStats->get_result()->fetch_assoc();

                        if ($partResult->num_rows == 0) {
                            echo "<div class='alert alert-info'>No participants in this club.</div>";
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
                                        </tr>
                                    </thead>
                                    <tbody>";

                            while ($p = $partResult->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$p['id']}</td>
                                        <td>" . htmlspecialchars($p['firstname']) . "</td>
                                        <td>" . htmlspecialchars($p['surname']) . "</td>
                                        <td>" . htmlspecialchars($p['email']) . "</td>
                                        <td>" . htmlspecialchars($p['power_output']) . "</td>
                                        <td>" . htmlspecialchars($p['distance']) . "</td>
                                      </tr>";
                            }
                            echo "</tbody></table></div>";

                            echo "<div class='row g-3 mt-3'>
                                    <div class='col-sm-6 col-lg-3'>
                                        <div class='card text-white stat-card bg-primary-stat h-100'>
                                            <div class='card-body'>
                                                <h5><i class='bi bi-map'></i> Total Distance</h5>
                                                <p class='card-text'>" . number_format($stats['total_distance'], 2) . " KM</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-sm-6 col-lg-3'>
                                        <div class='card text-white stat-card bg-success-stat h-100'>
                                            <div class='card-body'>
                                                <h5><i class='bi bi-graph-up'></i> Avg Distance</h5>
                                                <p class='card-text'>" . number_format($stats['avg_distance'], 2) . " KM</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-sm-6 col-lg-3'>
                                        <div class='card text-white stat-card bg-warning-stat h-100'>
                                            <div class='card-body'>
                                                <h5><i class='bi bi-lightning-charge'></i> Total Power</h5>
                                                <p class='card-text'>" . number_format($stats['total_power'], 2) . " W</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-sm-6 col-lg-3'>
                                        <div class='card text-white stat-card bg-danger-stat h-100'>
                                            <div class='card-body'>
                                                <h5><i class='bi bi-speedometer'></i> Avg Power</h5>
                                                <p class='card-text'>" . number_format($stats['avg_power'], 2) . " W</p>
                                            </div>
                                        </div>
                                    </div>
                                  </div>";
                        }
                        echo "</div></div>";
                    }
                }
            }
        } else {
            echo "<div class='alert alert-warning'><i class='bi bi-exclamation-triangle'></i> No search submitted. <a href='search_form.php'>Go back to search.</a></div>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
