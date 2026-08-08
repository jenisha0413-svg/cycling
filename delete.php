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
    <title>Delete Participant - Cit-E Cycling</title>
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
            <h1><i class="bi bi-trash"></i> Delete Participant</h1>
            <p class="text-muted">Remove a participant from the system</p>
        </div>
        <a href="admin_menu.php" class="btn btn-outline-secondary mb-4"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>

        <?php
        if (isset($_POST['confirm_delete'])) {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM participant WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            echo "<div class='alert alert-success'><i class='bi bi-check-circle'></i> Participant successfully deleted.</div>";
            echo "<a href='view_participants_edit_delete.php' class='btn btn-primary'><i class='bi bi-people'></i> Back to Participants</a>";
        }
        elseif (isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $conn->prepare("SELECT * FROM participant WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $participant = $result->fetch_assoc();

            if ($participant) {
                echo "
                <div class='row justify-content-center'>
                    <div class='col-md-6'>
                        <div class='card shadow-sm border-danger'>
                            <div class='card-header bg-danger text-white'>
                                <i class='bi bi-exclamation-triangle'></i> Confirm Deletion
                            </div>
                            <div class='card-body text-center p-4'>
                                <p class='fs-5 mb-1'>Are you sure you want to delete this participant?</p>
                                <p class='fs-4 fw-bold mb-4'>" . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . "</p>
                                <form method='POST'>
                                    <input type='hidden' name='id' value='{$participant['id']}'>
                                    <button type='submit' name='confirm_delete' class='btn btn-danger me-2'>
                                        <i class='bi bi-trash'></i> Yes, Delete
                                    </button>
                                    <a href='view_participants_edit_delete.php' class='btn btn-secondary'>
                                        <i class='bi bi-x-circle'></i> Cancel
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>";
            } else {
                echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle'></i> Participant not found.</div>";
            }
        }
        else {
            echo "<div class='alert alert-info'><i class='bi bi-info-circle'></i> No participant selected. <a href='view_participants_edit_delete.php'>Go back to participants list.</a></div>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
