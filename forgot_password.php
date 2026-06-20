<?php
// forgot_password.php
session_start();
include 'config.php'; // must contain $con

$message = "";
$message_type = "";

if (isset($_POST['reset'])) {

    $username = mysqli_real_escape_string($con, $_POST['username']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($new_password) || empty($confirm_password)) {
        $message = "All fields are required!";
        $message_type = "alert-danger";
    } elseif ($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
        $message_type = "alert-danger";
    } elseif (strlen($new_password) < 6) {
        $message = "Password must be at least 6 characters!";
        $message_type = "alert-danger";
    } else {
        // Use Prepared Statements to prevent SQL Injection
        $stmt = $con->prepare("SELECT * FROM user WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $check = $stmt->get_result();

        if ($check->num_rows == 0) {
            $message = "Username not found!";
            $message_type = "alert-danger";
        } else {
            // Update password using prepared statement
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $con->prepare("UPDATE user SET password=? WHERE username=?");
            $update_stmt->bind_param("ss", $hashed_password, $username);

            if ($update_stmt->execute()) {
                $message = "Password reset successfully!";
                $message_type = "alert-success";
            } else {
                $message = "Database error: " . $con->error;
                $message_type = "alert-danger";
            }
            $update_stmt->close();
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Premium Dark Modern Design System 
           (Matching index.php variables)
        */
        :root {
            --bg-body: #09090b;
            --bg-surface: #18181b;
            --accent-primary: #6366f1;
            --accent-secondary: #a855f7;
            --accent-tertiary: #ec4899;
            --accent-cyan: #06b6d4;
            --gradient-main: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            --gradient-text: linear-gradient(to right, #c084fc, #6366f1);
            --text-main: #ffffff;
            --text-muted: #a1a1aa;
            --text-dim: #71717a;
            --glass-border: rgba(255, 255, 255, 0.08);
            --glass-bg: rgba(255, 255, 255, 0.03);
            --radius-lg: 1rem;
            --radius-full: 9999px;
            --shadow-glow: 0 0 20px rgba(99, 102, 241, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Premium Dark High-Tech Background */
            background:
                linear-gradient(rgba(9, 9, 11, 0.82), rgba(9, 9, 11, 0.95)),
                url('images/bg.png') no-repeat center center fixed;
            background-size: cover;
            padding: 1.5rem;
        }

        a {
            text-decoration: none;
            transition: all 0.3s ease;
        }

        /* Auth Card Layout */
        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            position: relative;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        /* Top accent line */
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gradient-main);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent-secondary);
            box-shadow: var(--shadow-glow);
        }

        h2 {
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
            background: var(--gradient-text);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        p.subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* Inputs */
        .form-group {
            margin-bottom: 1.25rem;
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 2.8rem;
            /* Padding left for icon */
            font-size: 0.95rem;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-radius: 0.75rem;
            color: white;
            transition: all 0.3s ease;
            font-family: 'Outfit', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-primary);
            background: rgba(0, 0, 0, 0.3);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .form-control::placeholder {
            color: var(--text-dim);
        }

        /* Dynamic Validation Styles */
        .form-control:not(:placeholder-shown):invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        }

        .form-control:not(:placeholder-shown):valid {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.15);
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.3s;
        }

        .form-control:focus+.input-icon {
            color: var(--accent-primary);
        }

        /* New Password Eye Toggle CSS */
        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            font-size: 1rem;
            cursor: pointer;
            transition: color 0.3s;
            z-index: 10;
        }

        .toggle-password:hover {
            color: var(--accent-primary);
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 0.875rem;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: var(--radius-full);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: var(--gradient-main);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            box-shadow: 0 4px 25px rgba(99, 102, 241, 0.5);
            transform: translateY(-2px);
        }

        /* Alerts */
        .alert {
            padding: 0.875rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        /* Footer */
        .auth-footer {
            margin-top: 1.5rem;
            text-align: center;
        }

        .auth-footer a {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .auth-footer a:hover {
            color: var(--text-main);
        }
    </style>
</head>

<body>

    <div class="auth-card">

        <div class="auth-header">
            <div class="auth-icon">
                <i class="fas fa-unlock-keyhole"></i>
            </div>
            <h2>Forgot Password</h2>
            <p class="subtitle">Reset your account access securely</p>
        </div>

        <?php if ($message): ?>
            <div class="alert <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="post">

            <div class="form-group">
                <input type="text" name="username" class="form-control" placeholder="Enter Username *" required>
                <i class="fas fa-user input-icon"></i>
            </div>

            <div class="form-group">
                <input type="password" name="new_password" id="newPass" class="form-control"
                    placeholder="New Password *" required style="padding-right: 2.5rem;">
                <i class="fas fa-lock input-icon"></i>
                <i class="fas fa-eye toggle-password" id="toggleNewPass"></i>
            </div>

            <div class="form-group">
                <input type="password" name="confirm_password" id="confirmPass" class="form-control"
                    placeholder="Confirm New Password *" required style="padding-right: 2.5rem;">
                <i class="fas fa-lock input-icon"></i>
                <i class="fas fa-eye toggle-password" id="toggleConfirmPass"></i>
            </div>

            <button type="submit" name="reset" class="btn btn-primary">Reset Password</button>

        </form>

        <div class="auth-footer">
            <a href="login.php">
                <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Login
            </a>
        </div>

    </div>

    <script>
        const setupPasswordToggle = (toggleId, inputId) => {
            const toggleWrapper = document.querySelector(toggleId);
            const inputField = document.querySelector(inputId);

            if (toggleWrapper && inputField) {
                toggleWrapper.addEventListener('click', function () {
                    const type = inputField.getAttribute('type') === 'password' ? 'text' : 'password';
                    inputField.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }
        };

        setupPasswordToggle('#toggleNewPass', '#newPass');
        setupPasswordToggle('#toggleConfirmPass', '#confirmPass');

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