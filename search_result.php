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
    <title>Search Results - UK E-Sports League</title>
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
                <i class="fas fa-search me-3"></i>Search Results
            </h1>
        </div>
    </div>

    <div class="container my-5">
        <?php
        include 'dbconnect.php';
        
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $db_username, $db_password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                // Search for participant
                $searchTerm = trim($_POST['firstname_surname'] ?? '');
                
                if (empty($searchTerm)) {
                    echo '<div class="alert alert-warning">Please enter a search term.</div>';
                } else {
                    $stmt = $conn->prepare("
                        SELECT p.*, t.name as team_name, t.location as team_location 
                        FROM participant p 
                        LEFT JOIN team t ON p.team_id = t.id 
                        WHERE p.email LIKE ? OR p.firstname LIKE ? OR p.surname LIKE ?
                    ");
                    $searchPattern = "%$searchTerm%";
                    $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
                    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($participants)) {
                        echo '<div class="alert alert-info">No participants found matching "' . htmlspecialchars($searchTerm) . '".</div>';
                    } else {
                        echo '<h3>Participant Search Results</h3>';
                        foreach ($participants as $participant) {
                            $kd_ratio = ($participant['deaths'] > 0) ? round($participant['kills'] / $participant['deaths'], 2) : 'N/A';
                            
                            echo '<div class="result-card">
                                    <h5>' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '</h5>
                                    <p><strong>Email:</strong> ' . htmlspecialchars($participant['email']) . '</p>
                                    <p><strong>Team:</strong> ' . htmlspecialchars($participant['team_name'] ?? 'No Team') . '</p>
                                    <p><strong>Kills:</strong> ' . htmlspecialchars($participant['kills']) . ' | 
                                       <strong>Deaths:</strong> ' . htmlspecialchars($participant['deaths']) . ' | 
                                       <strong>K/D Ratio:</strong> ' . $kd_ratio . '</p>
                                  </div>';
                        }
                    }
                }
            } else {
                // Search for team
                $teamName = trim($_POST['team'] ?? '');
                
                if (empty($teamName)) {
                    echo '<div class="alert alert-warning">Please enter a team name.</div>';
                } else {
                    $stmt = $conn->prepare("
                        SELECT t.*, p.* 
                        FROM team t 
                        LEFT JOIN participant p ON t.id = p.team_id 
                        WHERE t.name LIKE ?
                        ORDER BY p.firstname, p.surname
                    ");
                    $searchPattern = "%$teamName%";
                    $stmt->execute([$searchPattern]);
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($results)) {
                        echo '<div class="alert alert-info">No teams found matching "' . htmlspecialchars($teamName) . '".</div>';
                    } else {
                        $teams = [];
                        foreach ($results as $row) {
                            if (!isset($teams[$row['id']])) {
                                $teams[$row['id']] = [
                                    'name' => $row['name'],
                                    'location' => $row['location'],
                                    'members' => []
                                ];
                            }
                            if ($row['firstname']) {
                                $teams[$row['id']]['members'][] = $row;
                            }
                        }
                        
                        foreach ($teams as $team) {
                            echo '<div class="result-card">
                                    <h3>Team: ' . htmlspecialchars($team['name']) . '</h3>
                                    <p>Location: ' . htmlspecialchars($team['location']) . '</p>
                                  </div>';
                            
                            if (empty($team['members'])) {
                                echo '<div class="alert alert-info">This team has no members yet.</div>';
                            } else {
                                $totalKills = 0;
                                $totalDeaths = 0;
                                
                                foreach ($team['members'] as $member) {
                                    $totalKills += $member['kills'];
                                    $totalDeaths += $member['deaths'];
                                    $kd_ratio = ($member['deaths'] > 0) ? round($member['kills'] / $member['deaths'], 2) : 'N/A';
                                    
                                    echo '<div class="card mb-3">
                                            <div class="card-body">
                                                <h6>' . htmlspecialchars($member['firstname'] . ' ' . $member['surname']) . '</h6>
                                                <p class="mb-0">' . htmlspecialchars($member['email']) . '</p>
                                                <p class="mb-0">Kills: ' . htmlspecialchars($member['kills']) . ' | 
                                                   Deaths: ' . htmlspecialchars($member['deaths']) . ' | 
                                                   K/D Ratio: ' . $kd_ratio . '</p>
                                            </div>
                                          </div>';
                                }
                                
                                $teamKdRatio = ($totalDeaths > 0) ? round($totalKills / $totalDeaths, 2) : 'N/A';
                                
                                echo '<div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h5>Team Statistics</h5>
                                            <p>Total Kills: ' . $totalKills . ' | Total Deaths: ' . $totalDeaths . ' | Team K/D Ratio: ' . $teamKdRatio . '</p>
                                        </div>
                                      </div>';
                            }
                        }
                    }
                }
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-danger">Database Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
        
        <div class="text-center mt-4">
            <a href="search_form.php" class="btn btn-custom me-3">New Search</a>
            <a href="admin_menu.php" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>