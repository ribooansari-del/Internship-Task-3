<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'blog');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Username already exists';
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            
            if ($stmt->execute([$username, $hashed_password])) {
                $success = 'Registration successful! You can now login.';
                $username = ''; // Clear form
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Blog System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .register-container {
            min-height: calc(100vh - 150px);
            display: flex;
            align-items: center;
        }
        .register-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-register:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }
        .password-requirements {
            font-size: 0.875rem;
            color: #6c757d;
        }
        .requirement-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        .requirement-item i {
            font-size: 0.75rem;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-journal-text me-2"></i>Blog System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="register.php">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house me-1"></i>Home
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Register Form -->
    <div class="register-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-6">
                    <div class="card register-card border-0">
                        <div class="card-body p-5">
                            <!-- Header -->
                            <div class="text-center mb-4">
                                <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 70px; height: 70px;">
                                    <i class="bi bi-person-plus-fill text-white" style="font-size: 2rem;"></i>
                                </div>
                                <h2 class="fw-bold text-primary">Create Account</h2>
                                <p class="text-muted">Join our blogging community</p>
                            </div>

                            <!-- Error Message -->
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo $error; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Success Message -->
                            <?php if ($success): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <?php echo $success; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <!-- Register Form -->
                            <form method="POST" action="">
                                <div class="mb-4">
                                    <label for="username" class="form-label fw-semibold">
                                        <i class="bi bi-person me-1"></i>Username
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="username" 
                                           name="username" 
                                           value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" 
                                           placeholder="Choose a username" 
                                           required>
                                    <div class="form-text">This will be your public display name.</div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="bi bi-lock me-1"></i>Password
                                    </label>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password" 
                                           placeholder="Create a password" 
                                           required>
                                    
                                    <!-- Password Requirements -->
                                    <div class="password-requirements mt-2">
                                        <div class="requirement-item">
                                            <i class="bi bi-circle"></i>
                                            <span>At least 6 characters</span>
                                        </div>
                                        <div class="requirement-item">
                                            <i class="bi bi-circle"></i>
                                            <span>Use a mix of letters and numbers</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="confirm_password" class="form-label fw-semibold">
                                        <i class="bi bi-lock-fill me-1"></i>Confirm Password
                                    </label>
                                    <input type="password" 
                                           class="form-control" 
                                           id="confirm_password" 
                                           name="confirm_password" 
                                           placeholder="Re-enter your password" 
                                           required>
                                    <div class="form-text">Please confirm your password.</div>
                                </div>
                                
                                <button type="submit" class="btn btn-register text-white w-100 mb-4">
                                    <i class="bi bi-person-plus me-2"></i>Create Account
                                </button>

                                <!-- Divider -->
                                <div class="position-relative text-center my-4">
                                    <hr>
                                    <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted">
                                        OR
                                    </span>
                                </div>

                                <!-- Links -->
                                <div class="text-center">
                                    <p class="text-muted mb-2">
                                        Already have an account? 
                                        <a href="login.php" class="text-decoration-none fw-bold text-primary">
                                            Login here
                                        </a>
                                    </p>
                                    <p class="text-muted">
                                        <a href="index.php" class="text-decoration-none">
                                            <i class="bi bi-arrow-left me-1"></i>Back to Home
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Registration Benefits -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-stars me-2 text-primary"></i>Why Register?
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start mb-3">
                                        <i class="bi bi-pencil-square text-success me-2 mt-1"></i>
                                        <div>
                                            <small class="fw-semibold d-block">Create Posts</small>
                                            <small class="text-muted">Share your thoughts and ideas</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-upload text-primary me-2 mt-1"></i>
                                        <div>
                                            <small class="fw-semibold d-block">Upload Files</small>
                                            <small class="text-muted">Attach images and documents</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start mb-3">
                                        <i class="bi bi-gear text-warning me-2 mt-1"></i>
                                        <div>
                                            <small class="fw-semibold d-block">Manage Content</small>
                                            <small class="text-muted">Edit and delete your posts</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-shield-check text-info me-2 mt-1"></i>
                                        <div>
                                            <small class="fw-semibold d-block">Secure Account</small>
                                            <small class="text-muted">Your data is protected</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Blog Management System</h5>
                    <p class="mb-0">A simple and powerful blog management platform.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Blog Management System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Password Confirmation Validation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const passwordRequirements = document.querySelectorAll('.requirement-item i');
            
            // Password strength indicator
            password.addEventListener('input', function() {
                const value = this.value;
                
                // Update requirements icons
                if (value.length >= 6) {
                    passwordRequirements[0].className = 'bi bi-check-circle-fill text-success me-2';
                } else {
                    passwordRequirements[0].className = 'bi bi-circle me-2';
                }
                
                if (/\d/.test(value) && /[a-zA-Z]/.test(value)) {
                    passwordRequirements[1].className = 'bi bi-check-circle-fill text-success me-2';
                } else {
                    passwordRequirements[1].className = 'bi bi-circle me-2';
                }
            });
            
            // Password confirmation validation
            confirmPassword.addEventListener('input', function() {
                if (password.value !== confirmPassword.value && confirmPassword.value !== '') {
                    confirmPassword.classList.add('is-invalid');
                    confirmPassword.classList.remove('is-valid');
                } else if (password.value === confirmPassword.value && confirmPassword.value !== '') {
                    confirmPassword.classList.add('is-valid');
                    confirmPassword.classList.remove('is-invalid');
                } else {
                    confirmPassword.classList.remove('is-valid', 'is-invalid');
                }
            });
        });
    </script>
</body>
</html>