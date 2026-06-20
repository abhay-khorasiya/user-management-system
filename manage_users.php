<?php
require_once 'auth.php';
include 'config.php';

// 1. SECURITY
if (!isset($_SESSION['user_id']) || $_SESSION['type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 2. SEARCH LOGIC
$search_condition = "";
$search_term = "";

if (isset($_GET['search'])) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $search_condition = "AND (username LIKE '%$search_term%' OR email LIKE '%$search_term%' OR phone LIKE '%$search_term%')";
}

// 3. FETCH USERS
$current_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user WHERE id != '$current_id' $search_condition ORDER BY id Asc";
$res = mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-shield-alt"></i> AdminPanel</h3>
            </div>

            <a href="admin.php" class="nav-link">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="manage_users.php" class="nav-link active">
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
                <h2>Manage Users</h2>
                <a href="admin.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <!-- Search Box -->
            <div class="card mb-4">
                <div class="card-body" style="padding: 1.5rem;">
                    <form method="get" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by name, email, or phone..."
                            value="<?php echo htmlspecialchars($search_term); ?>">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>

                        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="manage_users.php" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($res) > 0) {
                                $count = 1;
                                while ($row = mysqli_fetch_assoc($res)) {
                                    $initial = strtoupper(substr($row['username'], 0, 1));
                                    ?>
                                    <tr>
                                        <td><?php echo $count; ?></td>

                                        <td>
                                            <div class="d-flex align-center gap-2">
                                                <div
                                                    style="width: 35px; height: 35px; background: #e0f2fe; color: #0369a1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                                    <?php echo $initial; ?>
                                                </div>
                                                <div>
                                                    <div style="font-weight: 500;">
                                                        <?php echo htmlspecialchars($row['username']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td>
                                            <?php if ($row['type'] == 'admin'): ?>
                                                <span
                                                    style="background: #fdf2f8; color: #db2777; padding: 2px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; border: 1px solid #fbcfe8;">Admin</span>
                                            <?php else: ?>
                                                <span
                                                    style="background: #e0f2fe; color: #0284c7; padding: 2px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; border: 1px solid #bae6fd;">Regular</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (isset($row['status']) && ($row['status'] === 'inactive' || $row['status'] === 'block')): ?>
                                                <span
                                                    style="background: #fef2f2; color: #dc2626; padding: 2px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; border: 1px solid #fecaca;">Blocked</span>
                                            <?php else: ?>
                                                <span
                                                    style="background: #ecfdf5; color: #059669; padding: 2px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; border: 1px solid #a7f3d0;">Unblocked</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary"
                                                style="padding: 0.4rem 0.6rem;" title="Edit User">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger"
                                                style="padding: 0.4rem 0.6rem;"
                                                onclick="return confirm('Are you sure you want to delete this user?');"
                                                title="Delete User">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                    $count++;
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center p-4' style='color: #64748b;'>No matching users found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>

</html>