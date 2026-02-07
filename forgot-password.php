<?php
// Start session
session_start();

// Initialize variables
$email = '';
$error = '';
$success = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $email = trim($_POST['email'] ?? '');
    
    // Basic validation
    if (empty($email)) {
        $error = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Database connection
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $database = 'shophub';
        
        try {
            $conn = new mysqli($host, $user, $pass, $database);
            
            // Check connection
            if ($conn->connect_error) {
                throw new Exception('Database connection failed: ' . $conn->connect_error);
            }
            
            // Check if email exists
            $stmt = $conn->prepare('SELECT id, email FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                // Generate token
                $token = bin2hex(random_bytes(32));
                $user = $result->fetch_assoc();
                
                // Save token to database with expiration time (1 hour)
                $stmt = $conn->prepare('UPDATE users SET reset_token = ?, reset_token_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?');
                $stmt->bind_param('si', $token, $user['id']);
                $stmt->execute();
                
                // In production, send email with reset link
                $reset_link = "http://yourdomain.com/reset-password.php?token=" . $token;
                
                // For demo, display the link
                $success = 'Password reset link has been sent to your email. Check your email for further instructions.';
            } else {
                $error = 'Email address not found in our system.';
            }
            
            $stmt->close();
            $conn->close();
            
        } catch (Exception $e) {
            $error = 'An error occurred: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ShopHub</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: 500;
        }
        
        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef5350;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #66bb6a;
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <header class="navbar">
        <div class="container">
            <div class="navbar-content">
                <div class="logo">
                    <h1>ShopHub</h1>
                </div>
                <nav class="nav-menu">
                    <a href="index.html">Home</a>
                    <a href="index.html#categories">Categories</a>
                    <a href="index.html#deals">Deals</a>
                    <a href="index.html#contact">Contact</a>
                </nav>
                <div class="nav-right">
                    <input type="text" class="search-box" placeholder="Search products...">
                    <a href="cart.html" class="cart-icon">🛒 Cart</a>
                    <a href="login.php" class="login-btn">Login</a>
                </div>
            </div>
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-box">
            <h2>Forgot Password?</h2>
            <p class="auth-subtitle">Enter your email address and we'll send you a link to reset your password</p>

            <!-- Display error or success message -->
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="your@email.com" 
                           value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <button type="submit" class="auth-btn">Send Reset Link</button>
            </form>

            <div class="auth-footer">
                <p>Remember your password? <a href="login.php">Sign in here</a></p>
                <p>Don't have an account? <a href="register.php">Create one now</a></p>
            </div>
        </div>

        <div class="auth-benefits">
            <h3>Account Security</h3>
            <div class="benefit-item">
                <span class="benefit-icon">🔒</span>
                <p>Your account is secure with us</p>
            </div>
            <div class="benefit-item">
                <span class="benefit-icon">🔐</span>
                <p>We use encrypted passwords</p>
            </div>
            <div class="benefit-item">
                <span class="benefit-icon">📧</span>
                <p>Verify via email before resetting</p>
            </div>
            <div class="benefit-item">
                <span class="benefit-icon">⏱️</span>
                <p>Reset links expire after 1 hour</p>
            </div>
            <div class="benefit-item">
                <span class="benefit-icon">📱</span>
                <p>Two-factor authentication available</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 50px;">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About Us</h4>
                    <ul>
                        <li><a href="#">About ShopHub</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Customer Service</h4>
                    <ul>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Track Order</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                        <li><a href="#">Returns</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="#">Facebook</a>
                        <a href="#">Twitter</a>
                        <a href="#">Instagram</a>
                        <a href="#">LinkedIn</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 ShopHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <style>
        .auth-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            max-width: 1000px;
            margin: 50px auto;
            padding: 0 20px;
            min-height: calc(100vh - 300px);
            align-items: center;
        }

        .auth-box {
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .auth-box h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #333;
        }

        .auth-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input[type="email"]:focus {
            outline: none;
            border-color: #FFA500;
            box-shadow: 0 0 5px rgba(255, 165, 0, 0.3);
        }

        .auth-btn {
            width: 100%;
            background-color: #FFA500;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .auth-btn:hover {
            background-color: #FF6B6B;
        }

        .auth-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
        }

        .auth-footer p {
            margin: 10px 0;
        }

        .auth-footer a {
            color: #FFA500;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .auth-benefits {
            background-color: #f9f9f9;
            padding: 40px;
            border-radius: 8px;
        }

        .auth-benefits h3 {
            font-size: 22px;
            margin-bottom: 30px;
            color: #333;
        }

        .benefit-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .benefit-icon {
            font-size: 24px;
        }

        .benefit-item p {
            color: #666;
            margin: 0;
        }

        @media (max-width: 768px) {
            .auth-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .auth-box,
            .auth-benefits {
                padding: 20px;
            }

            .auth-box h2 {
                font-size: 22px;
            }
        }
    </style>
</body>
</html>
