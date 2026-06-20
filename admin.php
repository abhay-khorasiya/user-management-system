<?php
require_once 'auth.php';
include 'config.php';

// Ensure only admins can access this dashboard
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// 1. FETCH REGULAR USERS
$sql = "SELECT * FROM user WHERE type='user' ORDER BY id Asc";
$res = mysqli_query($con, $sql);

// 2. CALCULATE STATS
$q1 = mysqli_query($con, "SELECT id FROM user");
$totalUsers = $q1 ? mysqli_num_rows($q1) : 0;

$q2 = mysqli_query($con, "SELECT id FROM user WHERE type='user'");
$regularUsers = $q2 ? mysqli_num_rows($q2) : 0;

$q3 = mysqli_query($con, "SELECT id FROM user WHERE type='admin'");
$adminUsers = $q3 ? mysqli_num_rows($q3) : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-shield-alt"></i> AdminPanel</h3>
            </div>

            <a href="admin.php" class="nav-link active">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="manage_users.php" class="nav-link">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a href="index.php" class="nav-link">
                <i class="fas fa-globe"></i> Home
            </a>

            <div style="margin-top: auto;">
                <a href="logout.php" class="nav-link" style="color: #f87171;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">

            <div class="d-flex justify-between align-center mb-4">
                <h2>Dashboard Overview</h2>

                <a href="admin_profile.php" class="btn btn-secondary"
                    style="border-radius: 50px; padding: 0.5rem 1rem;">
                    <div class="d-flex align-center gap-2">
                        <img src="images/admin_avatar.png" alt="Admin"
                            style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                        <span style="font-size: 0.9rem;">Administrator</span>
                    </div>
                </a>
            </div>

            <!-- STATS CARDS -->
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

                <div class="card">
                    <div class="card-body d-flex justify-between align-center">
                        <div>
                            <h3 class="mb-0"><?php echo $totalUsers; ?></h3>
                            <p class="mb-0" style="font-size: 0.9rem;">Total Users</p>
                        </div>
                        <div style="font-size: 2.5rem; color: var(--primary-color); opacity: 0.2;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body d-flex justify-between align-center">
                        <div>
                            <h3 class="mb-0"><?php echo $regularUsers; ?></h3>
                            <p class="mb-0" style="font-size: 0.9rem;">Regular Members</p>
                        </div>
                        <div style="font-size: 2.5rem; color: var(--success-color, #10b981); opacity: 0.2;">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body d-flex justify-between align-center">
                        <div>
                            <h3 class="mb-0"><?php echo $adminUsers; ?></h3>
                            <p class="mb-0" style="font-size: 0.9rem;">Administrators</p>
                        </div>
                        <div style="font-size: 2.5rem; color: var(--secondary-color); opacity: 0.2;">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="card-header">
                    <h3 style="font-size: 1.1rem; margin: 0;">Recently Registered Users</h3>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($res && mysqli_num_rows($res) > 0) {
                                $count = 1;
                                while ($row = mysqli_fetch_assoc($res)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $count; ?></td>
                                        <td>
                                            <div class="d-flex align-center gap-2">
                                                <div
                                                    style="min-width: 32px; width: 32px; height: 32px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: bold; color: #0f172a;">
                                                    <?php echo strtoupper(substr($row['username'], 0, 1)); ?>
                                                </div>
                                                <?php echo htmlspecialchars($row['username']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td>
                                            <span
                                                style="padding: 0.25rem 0.75rem; background: #e0f2fe; color: #0284c7; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                                                <?php echo ucfirst($row['type']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary"
                                                style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                    $count++;
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="6" class="text-center p-4">No users found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>

</html>