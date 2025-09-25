<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Result - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-user-shield me-3"></i>Admin Login
            </h1>
            <p class="lead">Authentication in progress</p>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="result-card">
                    <?php
                    include 'dbconnect.php';
                    
                    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
                        $username = trim($_POST['username'] ?? '');
                        $password = trim(string: $_POST['password'] ?? '');
                        
                        if (empty($username) || empty($password)) {
                            echo '<div class="alert alert-danger" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>Error:</strong> Username and password are required.
                                  </div>';
                        } else {
                            try {
                                $conn = new PDO("mysql:host=$servername;dbname=$database", $db_username, $db_password);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                                // Check credentials against user table
                                $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ? AND password = ?");
                                $stmt->execute([$username, $password]);
                                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                                
                                if ($user) {
                                    // Set session variables
                                    $_SESSION['admin_logged_in'] = true;
                                    $_SESSION['admin_username'] = $username;
                                    $_SESSION['admin_id'] = $user['id'];
                                    
                                    echo '<div class="alert alert-success" role="alert">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Login Successful!</strong> Welcome to the admin area.
                                          </div>';
                                    
                                    echo '<div class="text-center mt-4">
                                            <a href="admin_menu.php" class="btn btn-custom btn-lg">
                                                <i class="fas fa-tachometer-alt me-2"></i>Go to Admin Dashboard
                                            </a>
                                          </div>';
                                } else {
                                    echo '<div class="alert alert-danger" role="alert">
                                            <i class="fas fa-times-circle me-2"></i>
                                            <strong>Login Failed:</strong> Invalid username or password.
                                          </div>';
                                    
                                    echo '<div class="text-center mt-4">
                                            <a href="admin_login.html" class="btn btn-outline-secondary">
                                                <i class="fas fa-arrow-left me-2"></i>Try Again
                                            </a>
                                          </div>';
                                }
                            } catch(PDOException $e) {
                                echo '<div class="alert alert-danger" role="alert">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <strong>Database Error:</strong> ' . htmlspecialchars($e->getMessage()) . '
                                      </div>';
                                
                                echo '<div class="text-center mt-4">
                                        <a href="admin_login.html" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left me-2"></i>Try Again
                                        </a>
                                      </div>';
                            }
                        }
                    } else {
                        echo '<div class="alert alert-warning" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Invalid Access:</strong> Please use the login form to access this page.
                              </div>';
                        
                        echo '<div class="text-center mt-4">
                                <a href="admin_login.html" class="btn btn-custom">
                                    <i class="fas fa-sign-in-alt me-2"></i>Go to Login
                                </a>
                              </div>';
                    }
                    ?>
                    
                    <div class="text-center mt-4">
                        <a href="index.html" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>