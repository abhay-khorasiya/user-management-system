<?php
// Start session
session_start();
// If user navigates to signup, destroy their existing session so they can create a fresh account
if (isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
}
include 'config.php';

// Initialize variables
$username = "";
$email = "";
$phone = "";
$error = "";
$success_msg = "";

if (isset($_POST['signup'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // We check if the 'phone' column exists in your DB to prevent crashes
    $checkPhone = mysqli_query($con, "SHOW COLUMNS FROM user LIKE 'phone'");
    $hasPhone = ($checkPhone && mysqli_num_rows($checkPhone) > 0);

    // ---------------------------------------------------------
    // CHECK IF USER ALREADY EXISTS
    // ---------------------------------------------------------
    $check_query = "SELECT * FROM user WHERE username = ? OR email = ?";
    $check_types = "ss";
    $check_params = [$username, $email];

    if ($hasPhone) {
        $check_query .= " OR phone = ?";
        $check_types .= "s";
        $check_params[] = $phone;
    }

    $check_stmt = $con->prepare($check_query);
    $user_exists = false;

    if ($check_stmt) {
        $check_stmt->bind_param($check_types, ...$check_params);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            $user_exists = true;
            $row = $result->fetch_assoc();
            
            if (strcasecmp($row['username'], $username) == 0) {
                $error = "Username already exists. Please choose a different username.";
            } elseif (strcasecmp($row['email'], $email) == 0) {
                $error = "Email address is already registered. Please use another email.";
            } elseif ($hasPhone && $row['phone'] === $phone) {
                $error = "Phone number is already registered. Please use another phone number.";
            } else {
                $error = "Account already exists with provided details.";
            }
        }
        $check_stmt->close();
    } else {
        $error = "Database Error: " . $con->error;
        $user_exists = true; // Prevent insert on error
    }

    if (!$user_exists) {
        // ---------------------------------------------------------
        // STORE PASSWORD AS SECURE HASH
        // ---------------------------------------------------------
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // --- DYNAMIC INSERT QUERY ---
        $query = "INSERT INTO user (username, password, email";
        $types = "sss";
        $params = [$username, $password, $email];

        // Add Phone to query if column exists
        if ($hasPhone) {
            $query .= ", phone";
            $types .= "s";
            $params[] = $phone;
        }

        $query .= ") VALUES (?, ?, ?";
        if ($hasPhone)
            $query .= ", ?";
        $query .= ")";

        // Prepare and Execute
        $stmt = $con->prepare($query);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                $success_msg = "Account created successfully! Redirecting to login...";
            } else {
                $error = "Registration failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Database Error: " . $con->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="auth-wrapper">

    <!-- Background Animation Elements -->
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>

    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p>Join us to get started with your new account</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success" role="alert" style="background: rgba(34, 197, 94, 0.1); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.2); padding: 0.875rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.9rem; font-weight: 500; text-align: center;">
                <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 2000);
            </script>
        <?php else: ?>

        <form method="post">

            <div class="form-group">
                <label class="form-label">Username <span style="color: #ef4444;">*</span></label>
                <input type="text" name="username" class="form-control" required autocomplete="off"
                    value="<?php echo htmlspecialchars($username); ?>" placeholder="Choose a username">
            </div>

            <div class="form-group">
                <label class="form-label">Email Address <span style="color: #ef4444;">*</span></label>
                <input type="email" name="email" class="form-control" required autocomplete="off"
                    value="<?php echo htmlspecialchars($email); ?>" placeholder="name@example.com"
                    pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" title="Please enter a valid email address">
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number <span style="color: #ef4444;">*</span></label>
                <input type="tel" name="phone" class="form-control" required autocomplete="off"
                    value="<?php echo htmlspecialchars($phone); ?>" placeholder="10-digit phone number"
                    pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
            </div>

            <div class="form-group" style="position: relative;">
                <label class="form-label">Password <span style="color: #ef4444;">*</span></label>
                <input type="password" name="password" id="signupPass" class="form-control" required autocomplete="off"
                    placeholder="Create a strong password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                    title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
                    style="padding-right: 2.5rem;">
                <i class="fas fa-eye toggle-password" id="toggleSignupPass"
                    style="position: absolute; right: 1rem; top: 40px; color: var(--text-dim); cursor: pointer; transition: color 0.3s; z-index: 10;"></i>
            </div>

            <label class="checkbox-container">
                <input type="checkbox" name="remember">
                <span class="checkmark"></span>
                Remember me
            </label>

            <button type="submit" name="signup" class="btn btn-primary btn-block">Register Account</button>

            <div class="text-center mt-3">
                <p style="font-size: 0.9rem;">Already have an account? <a href="login.php">Sign In</a></p>
            </div>

            <div class="text-center mt-3">
                <a href="index.php" style="color: #64748b; font-size: 0.85rem;"><i class="fas fa-arrow-left"></i> Back
                    to Home</a>
            </div>

        </form>
        <?php endif; ?>
    </div>

    <script>
        const toggleSignupPass = document.querySelector('#toggleSignupPass');
        const signupPass = document.querySelector('#signupPass');

        toggleSignupPass.addEventListener('click', function () {
            const type = signupPass.getAttribute('type') === 'password' ? 'text' : 'password';
            signupPass.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Add loading spinner on form submit
        const form = document.querySelector('form');
        const submitBtn = document.querySelector('button[type="submit"]');

        if (form && submitBtn) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.8';

                setTimeout(() => {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = submitBtn.name;
                    hiddenInput.value = '';
                    form.appendChild(hiddenInput);
                    form.submit();
                }, 1500);
            });
        }
    </script>
</body>

</html>