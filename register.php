<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registration Complete - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="fas fa-check-circle me-3"></i>Registration Complete
            </h1>
            <p class="lead">Thank you for registering for UK E-Sports League merchandise</p>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="success-card">
                    <?php
                    //including connection variables  
                    include 'dbconnect.php';

                    // Check if form was submitted
                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        // Validate required fields
                        $firstname = trim($_POST['firstname'] ?? '');
                        $surname = trim($_POST['surname'] ?? '');
                        $email = trim($_POST['email'] ?? '');
                        $terms = isset($_POST['terms']) ? $_POST['terms'] : '';

                        $errors = [];

                        // Validation
                        if (empty($firstname)) {
                            $errors[] = "First name is required.";
                        }
                        if (empty($surname)) {
                            $errors[] = "Surname is required.";
                        }
                        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "Valid email address is required.";
                        }
                        if ($terms !== 'yes') {
                            $errors[] = "You must accept the terms and conditions.";
                        }

                        if (empty($errors)) {
                            try {
                                $conn = new PDO("mysql:host=$servername;dbname=$database", $db_username, $db_password);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                
                                // Check if email already exists
                                $checkStmt = $conn->prepare("SELECT id FROM merchandise WHERE email = ?");
                                $checkStmt->execute([$email]);
                                
                                if ($checkStmt->rowCount() > 0) {
                                    echo '<div class="alert alert-warning" role="alert">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong>Email Already Registered:</strong> This email address is already registered for merchandise.
                                          </div>';
                                } else {
                                    // Insert new registration
                                    $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) VALUES (?, ?, ?, ?)");
                                    $result = $stmt->execute([$firstname, $surname, $email, 1]);
                                    
                                    if ($result) {
                                        echo '<div class="alert alert-success" role="alert">
                                                <i class="fas fa-check-circle me-2"></i>
                                                <strong>Success!</strong> Your registration has been completed successfully.
                                              </div>';
                                        
                                        echo '<div class="text-center mt-4">
                                                <h5>Registration Details</h5>
                                                <p><strong>Name:</strong> ' . htmlspecialchars($firstname . ' ' . $surname) . '</p>
                                                <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
                                                <p><strong>Registration Date:</strong> ' . date('F j, Y \a\t g:i A') . '</p>
                                              </div>';
                                    } else {
                                        echo '<div class="alert alert-danger" role="alert">
                                                <i class="fas fa-exclamation-circle me-2"></i>
                                                <strong>Error:</strong> There was a problem processing your registration. Please try again.
                                              </div>';
                                    }
                                }
                            } catch(PDOException $e) {
                                echo '<div class="alert alert-danger" role="alert">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <strong>Database Error:</strong> ' . htmlspecialchars($e->getMessage()) . '
                                      </div>';
                            }
                        } else {
                            echo '<div class="alert alert-danger" role="alert">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <strong>Validation Errors:</strong>
                                    <ul class="mb-0 mt-2">';
                            foreach ($errors as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul></div>';
                        }
                    } else {
                        echo '<div class="alert alert-warning" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Invalid Access:</strong> Please use the registration form to submit your information.
                              </div>';
                    }
                    ?>
                    
                    <div class="text-center mt-4">
                        <a href="index.html" class="btn btn-custom me-3">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                        <a href="register_form.html" class="btn btn-outline-secondary">
                            <i class="fas fa-plus me-2"></i>Register Another
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>