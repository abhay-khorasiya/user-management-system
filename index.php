<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus | User Management System</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="hero">
        <div class="container">

            <span
                style="color: var(--accent-cyan); font-weight: 600; letter-spacing: 2px; text-transform: uppercase; font-size: 0.9rem; margin-bottom: 1rem; display: block;">Next
                Gen Secure User Management System</span>

            <h1 class="hero-title" style="animation: fadeInUp 0.8s ease-out;">
                Secure Access <br>
                <span class="text-gradient">Redefined.</span>
            </h1>

            <p class="hero-subtitle" style="animation: fadeInUp 1s ease-out;">
                Experience the future of user management.
                A powerful, secure, and beautiful platform designed for modern enterprises.
            </p>

            <div class="grid-features">

                <a href="login.php" class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <h3>Member Login</h3>
                    <p>Access your personal dashboard securely.</p>
                    <span class="btn btn-primary mt-4">Sign In <i class="fas fa-arrow-right"
                            style="margin-left: 8px;"></i></span>
                </a>

                <a href="signup.php" class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Create Account</h3>
                    <p>Join the platform and get started instantly.</p>
                    <span class="btn btn-primary mt-4">Register <i class="fas fa-arrow-right"
                            style="margin-left: 8px;"></i></span>
                </a>

                <a href="admin_login.php" class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h3>Admin Portal</h3>
                    <p>Restricted access for system administrators.</p>
                    <span class="btn btn-primary mt-4">Admin Access<i class="fas fa-arrow-right"
                            style="margin-left: 8px;"></i></span>
                </a>

            </div>

        </div>
    </div>

    <!-- Premium Footer Section -->
    <footer class="site-footer" style="margin-top: 5rem;">
        <div class="container footer-content">
            <div class="footer-about">
                <h3>Nexus Security</h3>
                <p>A cutting-edge user management and authentication system built for modern web applications. Featuring
                    robust security, beautiful user interfaces, and seamless integration for the enterprise level.</p>
            </div>

            <div class="footer-contact">
                <h3>Contact Details</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> abhaykhorasiya316@gmail.com</li>
                    <li><i class="fas fa-phone"></i> +91 7984704079</li>
                    <li><i class="fas fa-map-marker-alt"></i>India</li>
                </ul>
            </div>

            <div class="footer-social">
                <h3 style="margin-bottom: 1.5rem;">Connect & Follow</h3>
                <div class="social-icons" style="gap: 1.25rem;">

                      
                <!-- Github -->
                    <a href="https://github.com/abhay-khorasiya" target="_blank" class="social-icon" title="GitHub">
                    <i class="fab fa-github"></i>
                    </a>

                <!-- LinkedIn -->
                    <a href="https://www.linkedin.com/in/abhay-khorasiya-a18220302/" target="_blank" class="social-icon" title="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                    </a>
                <!-- Instagram -->
                    <a href="https://instagram.com/abhay_khorasiya" target="_blank" class="social-icon" title="Instagram">
                    <i class="fab fa-instagram"></i>
                    </a>
        
                    <a href="#" class="social-icon" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; Next Gen Security System</p>
        </div>
    </footer>

</body>

</html>