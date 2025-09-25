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
    <title>Delete Participant - UK E-Sports League</title>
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
                <a class="nav-link" href="view_participants_edit_delete.php">
                    <i class="fas fa-users-cog me-1"></i>Manage Participants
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
                <i class="fas fa-trash me-3"></i>Delete Participant
            </h1>
            <p class="lead">Remove participant from the system</p>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="result-card">
                    <?php
                    include 'dbconnect.php';
                    
                    $participant = null;
                    $message = '';
                    $messageType = '';
                    
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        $participantId = $_GET['id'] ?? '';
                        
                        if (empty($participantId) || !is_numeric($participantId)) {
                            $message = 'Invalid participant ID.';
                            $messageType = 'danger';
                        } else {
                            // Get participant data first
                            $stmt = $conn->prepare("
                                SELECT p.*, t.name as team_name, t.location as team_location 
                                FROM participant p 
                                LEFT JOIN team t ON p.team_id = t.id 
                                WHERE p.id = ?
                            ");
                            $stmt->execute([$participantId]);
                            $participant = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if (!$participant) {
                                $message = 'Participant not found.';
                                $messageType = 'danger';
                            } else {
                                // Check if this is a confirmation request
                                if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
                                    // Delete the participant
                                    $stmt = $conn->prepare("DELETE FROM participant WHERE id = ?");
                                    $result = $stmt->execute([$participantId]);
                                    
                                    if ($result) {
                                        $message = 'Participant "' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '" has been successfully deleted from the system.';
                                        $messageType = 'success';
                                        $participant = null; // Clear participant data after deletion
                                    } else {
                                        $message = 'Failed to delete participant. Please try again.';
                                        $messageType = 'danger';
                                    }
                                }
                            }
                        }
                    } catch(PDOException $e) {
                        $message = 'Database Error: ' . $e->getMessage();
                        $messageType = 'danger';
                    }
                    
                    // Display message
                    if (!empty($message)) {
                        echo '<div class="alert alert-' . $messageType . ' alert-dismissible fade show" role="alert">
                                <i class="fas fa-' . ($messageType === 'success' ? 'check-circle' : 'exclamation-circle') . ' me-2"></i>
                                ' . htmlspecialchars($message) . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                              </div>';
                    }
                    
                    if ($participant) {
                        $kd_ratio = ($participant['deaths'] > 0) ? round($participant['kills'] / $participant['deaths'], 2) : 'N/A';
                        ?>
                        
                        <div class="text-center mb-4">
                            <i class="fas fa-exclamation-triangle fa-4x text-warning mb-3"></i>
                            <h3>Confirm Deletion</h3>
                            <p class="text-muted">Are you sure you want to delete this participant? This action cannot be undone.</p>
                        </div>
                        
                        <div class="card border-warning mb-4">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']); ?>
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($participant['email']); ?></p>
                                        <p class="mb-1"><strong>Team:</strong> <?php echo htmlspecialchars($participant['team_name'] ?? 'No Team'); ?></p>
                                        <p class="mb-0"><strong>Location:</strong> <?php echo htmlspecialchars($participant['team_location'] ?? 'N/A'); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Kills:</strong> <?php echo htmlspecialchars($participant['kills']); ?></p>
                                        <p class="mb-1"><strong>Deaths:</strong> <?php echo htmlspecialchars($participant['deaths']); ?></p>
                                        <p class="mb-0"><strong>K/D Ratio:</strong> <?php echo $kd_ratio; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <a href="delete.php?id=<?php echo $participant['id']; ?>&confirm=yes" 
                               class="btn btn-danger-custom btn-lg me-3"
                               onclick="return confirm('Final confirmation: Are you absolutely sure you want to delete this participant? This action cannot be undone.')">
                                <i class="fas fa-trash me-2"></i>Yes, Delete Participant
                            </a>
                            <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                        </div>
                        
                        <?php
                    } else {
                        echo '<div class="text-center">
                                <a href="view_participants_edit_delete.php" class="btn btn-custom">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Participants
                                </a>
                              </div>';
                    }
                    ?>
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