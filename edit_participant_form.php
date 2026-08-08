<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}
include 'dbconnect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM participant WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $participant = $result->fetch_assoc();

    if (!$participant) {
        header("Location: view_participants_edit_delete.php");
        exit();
    }
} else {
    header("Location: view_participants_edit_delete.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Participant Scores - Cit-E Cycling</title>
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
                    <li class="nav-item"><a class="nav-link" href="admin_menu.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="search_form.php"><i class="bi bi-search"></i> Search</a></li>
                    <li class="nav-item"><a class="nav-link" href="view_participants_edit_delete.php"><i class="bi bi-people"></i> Participants</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="page-header mb-4">
            <h1><i class="bi bi-pencil-square"></i> Update Participant Scores</h1>
            <p class="text-muted">Modify power output and distance for this participant</p>
        </div>
        <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary mb-4"><i class="bi bi-arrow-left"></i> Back to Participants</a>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header"><i class="bi bi-person"></i> <?php echo htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']); ?></div>
                    <div class="card-body">
                        <form action="edit_participant.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Firstname</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($participant['firstname']); ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Surname</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($participant['surname']); ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lightning-charge"></i> Power Output (watts)</label>
                                <input type="number" step="0.01" min="0" name="power_output" class="form-control" value="<?php echo htmlspecialchars($participant['power_output']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-map"></i> Distance (KM)</label>
                                <input type="number" step="0.01" min="0" name="distance" class="form-control" value="<?php echo htmlspecialchars($participant['distance']); ?>" required>
                            </div>
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($participant['id']); ?>">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg"></i> Update Scores</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
