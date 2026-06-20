<?php
require_once 'auth.php';
include 'config.php';

// Only admins should be able to edit other users
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// 1. Securely Get ID (Prevent SQL Injection)
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);

    // 2. Fetch user data
    $sql = "SELECT * FROM user WHERE id = '$id'";
    $res = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($res);

    if (!$row) {
        die("User not found!");
    }
} else {
    header("Location: admin.php");
    exit();
}

// 3. Update Data Logic
$error = "";
$success = "";

if (isset($_POST['update'])) {
    // Sanitize inputs
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $type = mysqli_real_escape_string($con, $_POST['type']);
    $status = mysqli_real_escape_string($con, $_POST['status']);

    $update_sql = "UPDATE user SET username='$username', email='$email', phone='$phone', type='$type', status='$status' WHERE id='$id'";

    if (mysqli_query($con, $update_sql)) {
        $success = "User updated successfully!";
        // Refresh data
        $row['username'] = $username;
        $row['email'] = $email;
        $row['phone'] = $phone;
        $row['type'] = $type;
        $row['status'] = $status;
    } else {
        $error = "Update Failed: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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

            <a href="admin.php" class="nav-link">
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
                <h2>Edit User Details</h2>
                <a href="admin.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <div class="card" style="max-width: 600px;">
                <div class="card-body">

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control"
                                value="<?php echo htmlspecialchars($row['username']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="<?php echo htmlspecialchars($row['email']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?php echo htmlspecialchars($row['phone']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <select name="type" class="form-control" required style="background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); color: white;">
                                <option value="user" <?php echo ($row['type'] == 'user') ? 'selected' : ''; ?> style="color: black;">User</option>
                                <option value="admin" <?php echo ($row['type'] == 'admin') ? 'selected' : ''; ?> style="color: black;">Admin</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Account Status</label>
                            <select name="status" class="form-control" required style="background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); color: white;">
                                <option value="unblock" <?php echo (!isset($row['status']) || $row['status'] === 'active' || $row['status'] === 'unblock' || $row['status'] === '') ? 'selected' : ''; ?> style="color: black;">Unblock</option>
                                <option value="block" <?php echo (isset($row['status']) && ($row['status'] === 'inactive' || $row['status'] === 'block')) ? 'selected' : ''; ?> style="color: black;">Block</option>
                            </select>
                        </div>

                        <div class="d-flex gap-4 mt-4">
                            <button type="submit" name="update" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <a href="admin.php" class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</body>

</html>