<?php
require_once 'auth.php';
include 'config.php'; // Connect to database

$current_user_id = $_SESSION['user_id'];

// 2. FETCH DATA FROM DATABASE
$sql = "SELECT * FROM user WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // 3. ASSIGN DATABASE VALUES TO VARIABLES
    $admin_name = $row['username'];
    $admin_email = $row['email'];
    $admin_phone = $row['phone'];
    $admin_type = $row['type'];
    $admin_id = $row['id'];
    
    // Note: We do NOT fetch the password to display it. It stays secure in the database.
} else {
    echo "<div style='text-align:center; padding:50px; color: white;'>User not found.</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Profile </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Specific Styles for Profile Banner Layout */
        .profile-header {
            position: relative;
            background: var(--gradient-main);
            height: 200px;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            overflow: hidden;
        }

        .profile-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(to top, var(--bg-surface), transparent);
        }

        .profile-content {
            margin-top: -60px;
            padding: 0 2rem 2rem;
            position: relative;
            z-index: 10;
        }

        .profile-avatar-xl {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--bg-surface);
            object-fit: cover;
            box-shadow: var(--shadow-glow);
            background: var(--bg-surface);
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .data-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
        }

        .data-card:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(99, 102, 241, 0.3);
            transform: translateY(-5px);
            box-shadow: var(--shadow-glow);
        }

        .data-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            .wrap-mobile {
                flex-direction: column;
                text-align: center;
            }
            .wrap-mobile > div {
                margin-top: 10px !important;
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body>

    <div class="dashboard-container">

        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-shield-virus" style="color: var(--accent-primary);"></i> AdminPanel</h3>
            </div>

            <a href="admin.php" class="nav-link">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="manage_users.php" class="nav-link">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a href="index.php" class="nav-link">
                <i class="fas fa-globe"></i>  Home
            </a>

            <div style="margin-top: auto;">
                <a href="logout.php" class="nav-link" style="color: #f87171;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <div class="main-content">

            <div class="d-flex justify-between align-center mb-4 animate-slide-up">
                <h2>My Profile</h2>
                <a href="admin.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Back to Dashboard
                </a>
            </div>

            <div class="card animate-slide-up delay-100" style="padding: 0; overflow: hidden;">

                <div class="profile-header"></div>

                <div class="profile-content">

                    <div class="d-flex align-center gap-4 wrap-mobile">
                        <img src="images/admin_avatar.png" alt="Profile" class="profile-avatar-xl animate-slide-up delay-200" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($admin_name); ?>&background=18181b&color=6366f1&size=120';">

                        <div style="margin-top: 60px;" class="animate-slide-up delay-300">
                            <h2 style="margin-bottom: 0.25rem;"><?php echo htmlspecialchars($admin_name); ?></h2>
                            <span style="padding: 0.25rem 0.75rem; background: rgba(99, 102, 241, 0.15); color: var(--accent-primary); border-radius: 20px; font-size: 0.85rem; border: 1px solid rgba(99, 102, 241, 0.3); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                                <?php echo htmlspecialchars($admin_type); ?>
                            </span>
                        </div>

                        <div style="margin-top: 60px; margin-left: auto;" class="animate-slide-up delay-300">
                            <a href="edit.php?id=<?php echo $admin_id; ?>" class="btn btn-primary">
                                <i class="fas fa-edit" style="margin-right: 8px;"></i> Edit Profile
                            </a>
                        </div>
                    </div>

                    <div class="data-grid">

                        <div class="data-card animate-slide-up delay-300">
                            <div class="data-icon">
                                <i class="fas fa-id-card"></i>
                            </div>
                            <div>
                                <small style="color: var(--text-muted); display: block;">System ID</small>
                                <span style="font-weight: 600; font-size: 1.1rem; color: white;">#<?php echo htmlspecialchars($admin_id); ?></span>
                            </div>
                        </div>

                        <div class="data-card animate-slide-up delay-400">
                            <div class="data-icon" style="color: var(--accent-secondary); background: rgba(168, 85, 247, 0.1);">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <small style="color: var(--text-muted); display: block;">Email Address</small>
                                <span style="font-weight: 500; font-size: 1rem; color: white;"><?php echo htmlspecialchars($admin_email); ?></span>
                            </div>
                        </div>

                        <div class="data-card animate-slide-up delay-500">
                            <div class="data-icon" style="color: var(--accent-cyan); background: rgba(6, 182, 212, 0.1);">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <small style="color: var(--text-muted); display: block;">Phone Number</small>
                                <span style="font-weight: 500; font-size: 1rem; color: white;"><?php echo htmlspecialchars($admin_phone); ?></span>
                            </div>
                        </div>

                        <div class="data-card animate-slide-up delay-500">
                            <div class="data-icon" style="color: var(--accent-tertiary); background: rgba(236, 72, 153, 0.1);">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div>
                                <small style="color: var(--text-muted); display: block;">Password</small>
                                <span style="font-weight: 800; font-size: 1.2rem; color: white; letter-spacing: 2px;">•••••••</span>
                            </div>
                        </div>

                        <div class="data-card animate-slide-up delay-500">
                            <div class="data-icon" style="color: #10b981; background: rgba(16, 185, 129, 0.1);">
                                <i class="fas fa-shield-check"></i>
                            </div>
                            <div>
                                <small style="color: var(--text-muted); display: block;">Account Status</small>
                                <span style="font-weight: 600; font-size: 1rem; color: #10b981;">Active & Secured</span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</body>

</html>