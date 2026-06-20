<?php
require_once 'auth.php';
include 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Handle backward compatibility for ?id= parameter and security check
if (isset($_GET['id'])) {
    $requested_id = mysqli_real_escape_string($con, $_GET['id']);
    // SECURITY FIX: Only allow user to see their own profile, unless admin
    if ($_SESSION['user_id'] != $requested_id && $_SESSION['type'] != 'admin') {
        header("Location: regular.php?id=" . $_SESSION['user_id']);
        exit();
    }
    $id = $requested_id;
} else {
    $id = $_SESSION['user_id'];
}

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';
$error = '';
$success = '';

// Handle Password Change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password
    $stmt = $con->prepare("SELECT password FROM user WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();
    $hashed_password = $data['password'];
    $stmt->close();

    if (!password_verify($current_password, $hashed_password) && $current_password !== $hashed_password) {
        $error = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and confirm password do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters long.";
    } else {
        $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $update_stmt = $con->prepare("UPDATE user SET password=? WHERE id=?");
        $update_stmt->bind_param("si", $new_hashed, $id);
        if ($update_stmt->execute()) {
            $success = "Password changed successfully.";
        } else {
            $error = "Failed to update password.";
        }
        $update_stmt->close();
    }
}

// Fetch user data
$sql = "SELECT * FROM user WHERE id = '$id'";
$res = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($res);

if (empty($row)) {
    echo "<div style='text-align:center; padding:50px; font-family: sans-serif; color: white;'>User not found. <a href='login.php' style='color: #6366f1;'>Return</a></div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-row {
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--glass-border);
            padding: 1.25rem 0;
        }

        .form-row:last-of-type {
            border-bottom: none;
        }

        .form-label-col {
            width: 200px;
            font-weight: 600;
            color: var(--text-main);
            margin: 0;
            font-size: 0.95rem;
        }

        .form-input-col {
            flex: 1;
        }

        .form-input-col .form-control {
            margin: 0;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            padding: 0.75rem 1rem;
            border-radius: 6px;
        }

        .form-input-col .form-control:focus {
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        @media (max-width: 600px) {
            .form-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .form-label-col {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-header" style="margin-bottom: 1.5rem;">
                <h3 style="margin: 0;">User Panel</h3>
            </div>

            <div
                style="color: var(--text-muted); font-size: 0.75rem; font-weight: 600; margin-bottom: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase;">
                CORE</div>

            <a href="regular.php?action=dashboard"
                class="nav-link <?php echo ($action == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="regular.php?action=profile" class="nav-link <?php echo ($action == 'profile') ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Profile
            </a>
            <a href="regular.php?action=change_password"
                class="nav-link <?php echo ($action == 'change_password') ? 'active' : ''; ?>">
                <i class="fas fa-key"></i> Change Password
            </a>

            <div style="margin-top: auto;">
                <a href="logout.php" class="nav-link" style="color: #fca5a5; opacity: 0.9;">
                    <i class="fas fa-sign-out-alt"></i> Signout
                </a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">

            <div class="d-flex align-center mb-4" style="gap: 1.25rem;">
                <i class="fas fa-bars" style="font-size: 1.4rem; cursor: pointer; color: var(--text-muted);"></i>
                <h2 style="margin: 0; font-size: 1.8rem;">
                    <?php
                    if ($action == 'change_password')
                        echo 'Change Password';
                    elseif ($action == 'profile')
                        echo 'Profile';
                    else
                        echo 'Dashboard';
                    ?>
                </h2>
            </div>

            <?php if ($action == 'change_password'): ?>
                <div class="card" style="max-width: 800px;">
                    <div class="card-body" style="padding: 0;">

                        <div style="padding: 2rem;">
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger" style="justify-content: flex-start;"><i
                                        class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
                            <?php endif; ?>
                            <?php if (!empty($success)): ?>
                                <div class="alert alert-success" style="justify-content: flex-start;"><i
                                        class="fas fa-check-circle"></i> <?php echo $success; ?></div>
                            <?php endif; ?>

                            <form method="post" action="regular.php?action=change_password">
                                <div
                                    style="border: 1px solid var(--glass-border); border-radius: var(--radius-md); padding: 0 1.5rem; background: rgba(0,0,0,0.1);">

                                    <div class="form-row">
                                        <div class="form-label-col">Current Password</div>
                                        <div class="form-input-col">
                                            <input type="password" name="current_password" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-label-col">New Password</div>
                                        <div class="form-input-col">
                                            <input type="password" name="new_password" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-label-col">Confirm Password</div>
                                        <div class="form-input-col">
                                            <input type="password" name="confirm_password" class="form-control" required>
                                        </div>
                                    </div>

                                </div>

                                <div class="mt-4 text-center">
                                    <button type="submit" name="change_password" class="btn btn-primary"
                                        style="padding: 0.75rem 2rem; background: #2563eb; border-radius: 6px; box-shadow: none;">Change</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php elseif ($action == 'profile'): ?>
                <!-- Profile View -->
                <div class="card animate-slide-up" style="max-width: 600px; border-top: 4px solid var(--accent-primary);">
                    <div class="card-body text-center">
                        <div
                            style="width: 100px; height: 100px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--glass-border); border-radius: 50%; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: var(--accent-cyan); box-shadow: var(--shadow-glow);">
                            <i class="fas fa-user-astronaut"></i>
                        </div>

                        <h2 class="mb-1 text-gradient"><?php echo htmlspecialchars($row['username']); ?></h2>
                        <p class="mb-4" style="color: var(--text-muted); font-weight: 300;">User Profile Data</p>

                        <div
                            style="text-align: left; background: rgba(0, 0, 0, 0.3); padding: 1.5rem; border-radius: var(--radius-lg); border: 1px solid var(--glass-border);">
                            <div class="d-flex justify-between align-center mb-3"
                                style="border-bottom: 1px solid var(--glass-border); padding-bottom: 0.85rem;">
                                <span style="font-weight: 500; color: var(--text-muted);">
                                    <i class="fas fa-id-badge" style="width: 25px; color: var(--accent-primary);"></i> User
                                    ID
                                </span>
                                <span
                                    style="font-weight: 600; letter-spacing: 1px;">#<?php echo htmlspecialchars($row['id']); ?></span>
                            </div>

                            <div class="d-flex justify-between align-center mb-3"
                                style="border-bottom: 1px solid var(--glass-border); padding-bottom: 0.85rem;">
                                <span style="font-weight: 500; color: var(--text-muted);">
                                    <i class="fas fa-envelope" style="width: 25px; color: var(--accent-secondary);"></i>
                                    Email
                                </span>
                                <span style="color: var(--text-main);"><?php echo htmlspecialchars($row['email']); ?></span>
                            </div>

                            <div class="d-flex justify-between align-center mb-3"
                                style="border-bottom: 1px solid var(--glass-border); padding-bottom: 0.85rem;">
                                <span style="font-weight: 500; color: var(--text-muted);">
                                    <i class="fas fa-phone" style="width: 25px; color: var(--accent-tertiary);"></i> Phone
                                </span>
                                <span style="color: var(--text-main);"><?php echo htmlspecialchars($row['phone']); ?></span>
                            </div>

                            <div class="d-flex justify-between align-center">
                                <span style="font-weight: 500; color: var(--text-muted);">
                                    <i class="fas fa-shield-alt" style="width: 25px; color: var(--accent-cyan);"></i> Type
                                </span>
                                <span
                                    style="background: rgba(6, 182, 212, 0.15); color: var(--accent-cyan); padding: 4px 12px; border-radius: var(--radius-full); font-size: 0.85rem; font-weight: 600; border: 1px solid rgba(6, 182, 212, 0.3); text-transform: uppercase; letter-spacing: 1px;">
                                    <?php echo htmlspecialchars($row['type']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <!-- Dashboard View -->
                <div class="card animate-slide-up" style="max-width: 600px; border-top: 4px solid var(--accent-primary);">
                    <div class="card-body text-center">
                        <div
                            style="width: 100px; height: 100px; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--glass-border); border-radius: 50%; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: var(--accent-primary); box-shadow: var(--shadow-glow);">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h2 class="mb-1 text-gradient">Welcome, <?php echo htmlspecialchars($row['username']); ?>!</h2>
                        <p class="mb-4" style="color: var(--text-muted); font-weight: 300;">Welcome to your user dashboard.
                        </p>

                        <div class="mt-4">
                            <a href="regular.php?action=profile" class="btn btn-primary"
                                style="padding: 0.75rem 2rem; border-radius: 6px;">
                                <i class="fas fa-user" style="margin-right: 8px;"></i> View Profile
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>

</html>