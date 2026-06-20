<?php
session_start();
// If user navigates to login, destroy their existing session so they can log in fresh
if (isset($_SESSION['user_id'])) {
    session_unset();
    session_destroy();
}
include 'config.php';

$active_tab = "login";
$error = "";

/* LOGIN LOGIC */
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use Prepared Statements to prevent SQL Injection
    $stmt = $con->prepare("SELECT * FROM user WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if (!$res) {
        $error = "Database Query Failed";
    } else {
        $data = $res->fetch_assoc();

        if (empty($data) || (!password_verify($password, $data['password']) && $password !== $data['password'])) {
            $error = "Invalid Username or Password";
        } elseif (isset($data['status']) && ($data['status'] === 'inactive' || $data['status'] === 'block')) {
            $error = "Account is blocked. Please contact administrator.";
        } else {
            // Set session and redirect based on user type
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['type'] = $data['type'];
            if ($data['type'] == "admin") {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: regular.php?id=" . $data['id']);
                exit();
            }
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Secure Login </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Premium Dark Modern Design System */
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
            color: var(--text-muted);
        }

        a:hover {
            color: var(--text-main);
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
            /* Added 2.5rem right padding so text doesn't overlap the eye icon */
            padding: 0.875rem 2.5rem 0.875rem 2.8rem;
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Footer Links */
        .auth-footer {
            margin-top: 1.5rem;
            text-align: center;
            border-top: 1px solid var(--glass-border);
            padding-top: 1.5rem;
        }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body>

    <div class="auth-card">

        <div class="auth-header">
            <div class="auth-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2>Welcome Back</h2>
            <p class="subtitle">Please enter your credentials to login</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <input type="text" name="username" class="form-control" required autocomplete="off"
                    placeholder="Username ">
                <i class="fas fa-user input-icon"></i>
            </div>

            <div class="form-group" style="margin-bottom: 0.5rem;">
                <input type="password" name="password" id="loginPass" class="form-control" required autocomplete="off"
                    placeholder="Password ">
                <i class="fas fa-lock input-icon"></i>
                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
            </div>

            <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>

            <button type="submit" name="login" class="btn btn-primary">Sign In</button>
        </form>

        <div class="auth-footer">
            <p style="color: var(--text-dim); font-size: 0.9rem; margin-bottom: 0.5rem;">Don't have an account?</p>
            <a href="signup.php" style="color: var(--text-main); font-weight: 600;">Sign Up Here</a>

            <div style="margin-top: 1.5rem;">
                <a href="index.php" style="font-size: 0.85rem; display: inline-flex; align-items: center;">
                    <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Home
                </a>
            </div>
        </div>

    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#loginPass');

        togglePassword.addEventListener('click', function () {
            // Toggle the type attribute between password and text
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);

            // Toggle the eye / eye-slash icon class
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