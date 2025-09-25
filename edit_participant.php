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
    <title>Edit Participant - UK E-Sports League</title>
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
                <i class="fas fa-edit me-3"></i>Edit Participant Scores
            </h1>
            <p class="lead">Update kills and deaths for the selected participant</p>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
    <?php
        include 'dbconnect.php';
                    
                    $participant = null;
                    $message = '';
                    $messageType = '';
                    
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$database", $db_username, $db_password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            // Handle form submission
                            $id = $_POST['id'] ?? '';
                            $kills = $_POST['kills'] ?? '';
                            $deaths = $_POST['deaths'] ?? '';
                            
                            // Validation
                            if (empty($id) || !is_numeric($id)) {
                                $message = 'Invalid participant ID.';
                                $messageType = 'danger';
                            } elseif (!is_numeric($kills) || $kills < 0) {
                                $message = 'Kills must be a valid number (0 or greater).';
                                $messageType = 'danger';
                            } elseif (!is_numeric($deaths) || $deaths < 0) {
                                $message = 'Deaths must be a valid number (0 or greater).';
                                $messageType = 'danger';
                            } else {
                                // Update participant
                                $stmt = $conn->prepare("UPDATE participant SET kills = ?, deaths = ? WHERE id = ?");
                                $result = $stmt->execute([$kills, $deaths, $id]);
                                
                                if ($result) {
                                    $message = 'Participant scores updated successfully!';
                                    $messageType = 'success';
                                } else {
                                    $message = 'Failed to update participant scores.';
                                    $messageType = 'danger';
                                }
                            }
                        }
                        
                        // Get participant ID from URL or form
                        $participantId = $_GET['id'] ?? $_POST['id'] ?? '';
                        
                        if (empty($participantId) || !is_numeric($participantId)) {
                            $message = 'Invalid participant ID.';
                            $messageType = 'danger';
                        } else {
                            // Get participant data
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
                            }
                        }
                    } catch(PDOException $e) {
                        $message = 'Database Error: ' . $e->getMessage();
                        $messageType = 'danger';
                    }
                    
                    // Display message if any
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
                            <h4>Edit Scores for: <?php echo htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']); ?></h4>
                            <p class="text-muted"><?php echo htmlspecialchars($participant['email']); ?> | 
                               Team: <?php echo htmlspecialchars($participant['team_name'] ?? 'No Team'); ?></p>
                        </div>
                        
                        <form action="edit_participant.php" method="POST" id="editForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstname" class="form-label">
                                        <i class="fas fa-user me-2"></i>First Name
                                    </label>
                                    <input type="text" class="form-control" id="firstname" name="firstname" 
                                           value="<?php echo htmlspecialchars($participant['firstname']); ?>" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="surname" class="form-label">
                                        <i class="fas fa-user me-2"></i>Surname
                                    </label>
                                    <input type="text" class="form-control" id="surname" name="surname" 
                                           value="<?php echo htmlspecialchars($participant['surname']); ?>" disabled>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kills" class="form-label">
                                        <i class="fas fa-crosshairs me-2"></i>Kills *
                                    </label>
                                    <input type="number" class="form-control" id="kills" name="kills" 
                                           value="<?php echo htmlspecialchars($participant['kills']); ?>" 
                                           min="0" step="0.1" required>
                                    <div class="invalid-feedback">
                                        Please enter a valid number for kills (0 or greater).
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="deaths" class="form-label">
                                        <i class="fas fa-skull me-2"></i>Deaths *
                                    </label>
                                    <input type="number" class="form-control" id="deaths" name="deaths" 
                                           value="<?php echo htmlspecialchars($participant['deaths']); ?>" 
                                           min="0" step="0.1" required>
                                    <div class="invalid-feedback">
                                        Please enter a valid number for deaths (0 or greater).
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6>Current K/D Ratio: <span class="text-primary"><?php echo $kd_ratio; ?></span></h6>
                                        <small class="text-muted">This will be recalculated after you save changes</small>
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($participant['id']); ?>">
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-custom btn-lg me-3">
                                    <i class="fas fa-save me-2"></i>Update Scores
                                </button>
                                <a href="view_participants_edit_delete.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                        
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        document.getElementById('editForm').addEventListener('submit', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            var kills = document.getElementById('kills');
            var deaths = document.getElementById('deaths');
            var isValid = true;
            
            // Reset validation states
            [kills, deaths].forEach(function(field) {
                field.classList.remove('is-valid', 'is-invalid');
            });
            
            // Validate kills
            if (kills.value === '' || isNaN(kills.value) || parseFloat(kills.value) < 0) {
                kills.classList.add('is-invalid');
                isValid = false;
            } else {
                kills.classList.add('is-valid');
            }
            
            // Validate deaths
            if (deaths.value === '' || isNaN(deaths.value) || parseFloat(deaths.value) < 0) {
                deaths.classList.add('is-invalid');
                isValid = false;
            } else {
                deaths.classList.add('is-valid');
            }
            
            if (isValid) {
                this.submit();
            }
        });
    </script>
</body>
</html>