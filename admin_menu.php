<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i class="fas fa-gamepad me-2"></i>UK E-Sports League
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user-shield me-1"></i>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-tachometer-alt me-3"></i>Admin Dashboard
            </h1>
            <p class="lead">Manage participants, teams, and tournament data</p>
        </div>
    </div>

    <div class="container my-5">
        <!-- Quick Stats -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="stats-card text-center">
                    <h3><i class="fas fa-chart-line me-2"></i>Quick Statistics</h3>
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <h4 class="mb-1">30</h4>
                            <p class="mb-0">Total Participants</p>
                        </div>
                        <div class="col-md-3">
                            <h4 class="mb-1">4</h4>
                            <p class="mb-0">Active Teams</p>
                        </div>
                        <div class="col-md-3">
                            <h4 class="mb-1">10</h4>
                            <p class="mb-0">Tournament Cities</p>
                        </div>
                        <div class="col-md-3">
                            <h4 class="mb-1">3</h4>
                            <p class="mb-0">Days per Tournament</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Actions -->
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card admin-card h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-search fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Search & View</h5>
                        <p class="card-text">Search for participants by email or gamertag, or search for teams and view their statistics including K/D ratios.</p>
                        <a href="search_form.php" class="btn btn-custom">
                            <i class="fas fa-search me-2"></i>Search Participants & Teams
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card admin-card h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-users-cog fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Manage Participants</h5>
                        <p class="card-text">View all participants, edit their kills and deaths, or delete participants from the system.</p>
                        <a href="view_participants_edit_delete.php" class="btn btn-custom">
                            <i class="fas fa-users-cog me-2"></i>Manage Participants
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>Admin Guidelines
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Search Functionality:</h6>
                                <ul>
                                    <li>Search participants by email or gamertag</li>
                                    <li>Search teams by team name</li>
                                    <li>View individual and team K/D ratios</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Participant Management:</h6>
                                <ul>
                                    <li>Update kills and deaths for participants</li>
                                    <li>Delete participants with confirmation</li>
                                    <li>View all participant information</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 UK E-Sports League. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>