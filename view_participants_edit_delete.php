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
    <title>Manage Participants - UK E-Sports League</title>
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
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin_menu.php">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                <a class="nav-link" href="search_form.php">
                    <i class="fas fa-search me-1"></i>Search
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-users-cog me-3"></i>Manage Participants
            </h1>
            <p class="lead">View, edit, or delete participant information</p>
        </div>
    </div>

    <div class="container my-5">
        <?php
        include 'dbconnect.php';
        
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $db_username, $db_password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Get all participants with team information
            $stmt = $conn->prepare("
                SELECT p.*, t.name as team_name, t.location as team_location 
                FROM participant p 
                LEFT JOIN team t ON p.team_id = t.id 
                ORDER BY p.firstname, p.surname
            ");
            $stmt->execute();
            $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($participants)) {
                echo '<div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>No Participants Found:</strong> There are no participants in the system yet.
                      </div>';
            } else {
                echo '<div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5><i class="fas fa-chart-bar me-2"></i>Total Participants: ' . count($participants) . '</h5>
                                </div>
                            </div>
                        </div>
                      </div>';
                
                foreach ($participants as $participant) {
                    $kd_ratio = ($participant['deaths'] > 0) ? round($participant['kills'] / $participant['deaths'], 2) : 'N/A';
                    
                    echo '<div class="card participant-card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="card-title mb-2">
                                            <i class="fas fa-user me-2"></i>' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '
                                        </h5>
                                        <p class="card-text mb-1">
                                            <i class="fas fa-envelope me-2"></i>' . htmlspecialchars($participant['email']) . '
                                        </p>
                                        <p class="card-text mb-0">
                                            <i class="fas fa-users me-2"></i>' . htmlspecialchars($participant['team_name'] ?? 'No Team') . 
                                            ' (' . htmlspecialchars($participant['team_location'] ?? 'N/A') . ')
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="mb-2">
                                                <span class="stats-badge">Kills: ' . htmlspecialchars($participant['kills']) . '</span>
                                            </div>
                                            <div class="mb-2">
                                                <span class="stats-badge">Deaths: ' . htmlspecialchars($participant['deaths']) . '</span>
                                            </div>
                                            <div>
                                                <span class="stats-badge">K/D: ' . $kd_ratio . '</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <div class="btn-group-vertical" role="group">
                                            <a href="edit_participant.php?id=' . $participant['id'] . '" class="btn btn-custom btn-sm mb-2">
                                                <i class="fas fa-edit me-1"></i>Edit Scores
                                            </a>
                                            <a href="delete.php?id=' . $participant['id'] . '" class="btn btn-danger-custom btn-sm" 
                                               onclick="return confirm(\'Are you sure you want to delete ' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '? This action cannot be undone.\')">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          </div>';
                }
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Database Error:</strong> ' . htmlspecialchars($e->getMessage()) . '
                  </div>';
        }
        ?>
        
        <div class="text-center mt-4">
            <a href="admin_menu.php" class="btn btn-custom">
                <i class="fas fa-tachometer-alt me-2"></i>Back to Dashboard
            </a>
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