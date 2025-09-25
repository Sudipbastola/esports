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
    <title>Search Participants & Teams - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="admin_menu.php">
                <i class="fas fa-gamepad me-2"></i>UK E-Sports League
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_menu.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user-shield me-1"></i><?php echo htmlspecialchars($_SESSION['admin_username']); ?>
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
                <i class="fas fa-search me-3"></i>Search Participants & Teams
            </h1>
            <p class="lead">Find participants by email or gamertag, or search for teams and view their statistics</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-6">
                <div class="card search-card">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-user fa-3x text-primary mb-3"></i>
                            <h4>Search Individual Participant</h4>
                            <p class="text-muted">Search by email or gamertag to find participant information</p>
                        </div>
                        
                        <form action="search_result.php" method="POST" id="participantSearchForm">
                            <div class="mb-3">
                                <label for="firstname_surname" class="form-label">
                                    <i class="fas fa-search me-2"></i>Email or Gamertag
                                </label>
                                <input type="text" class="form-control" id="firstname_surname" name="firstname_surname" 
                                       placeholder="Enter email or gamertag" required>
                                <div class="invalid-feedback">
                                    Please enter an email or gamertag to search.
                                </div>
                            </div>
                            
                            <input type="hidden" name="participant" value="1">
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-custom btn-lg w-100">
                                    <i class="fas fa-search me-2"></i>Search Participant
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card search-card">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-users fa-3x text-success mb-3"></i>
                            <h4>Search Team</h4>
                            <p class="text-muted">Search by team name to view all team members and statistics</p>
                        </div>
                        
                        <form action="search_result.php" method="POST" id="teamSearchForm">
                            <div class="mb-3">
                                <label for="team" class="form-label">
                                    <i class="fas fa-users me-2"></i>Team Name
                                </label>
                                <input type="text" class="form-control" id="team" name="team" 
                                       placeholder="Enter team name" required>
                                <div class="invalid-feedback">
                                    Please enter a team name to search.
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-custom btn-lg w-100">
                                    <i class="fas fa-users me-2"></i>Search Team
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Tips -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-lightbulb me-2"></i>Search Tips
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Participant Search:</h6>
                                <ul>
                                    <li>Search by exact email address</li>
                                    <li>Search by gamertag (firstname or surname)</li>
                                    <li>Results will show all participant information</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Team Search:</h6>
                                <ul>
                                    <li>Search by exact team name</li>
                                    <li>View all team members</li>
                                    <li>See individual and team K/D ratios</li>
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
    <script>
        // Form validation for participant search
        document.getElementById('participantSearchForm').addEventListener('submit', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            var searchTerm = document.getElementById('firstname_surname');
            
            if (searchTerm.value.trim() === '') {
                searchTerm.classList.add('is-invalid');
            } else {
                searchTerm.classList.remove('is-invalid');
                searchTerm.classList.add('is-valid');
                this.submit();
            }
        });

        // Form validation for team search
        document.getElementById('teamSearchForm').addEventListener('submit', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            var teamName = document.getElementById('team');
            
            if (teamName.value.trim() === '') {
                teamName.classList.add('is-invalid');
            } else {
                teamName.classList.remove('is-invalid');
                teamName.classList.add('is-valid');
                this.submit();
            }
        });
    </script>
</body>
</html>