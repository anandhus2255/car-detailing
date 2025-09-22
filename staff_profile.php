<?php
session_start();
include('db.php');

// Check if staff is logged in
if (!isset($_SESSION['staffid'])) {
    header("Location: login.php");
    exit();
}

$staffid = $_SESSION['staffid'];
$message = "";
$error = "";

// Fetch current staff data
$sql = "SELECT * FROM staff WHERE id = '$staffid'";
$result = mysqli_query($conn, $sql);
$staff = mysqli_fetch_assoc($result);

// Handle form submission
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    
    $old_email = $staff['email'];
    $old_password = $staff['password'];
    
    // Validation
    if (empty($name) || empty($email)) {
        $error = "Name and email are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $error = "New passwords do not match!";
    } else {
        // Check if email is already taken by another staff member
        if ($email !== $old_email) {
            $check_email = "SELECT * FROM staff WHERE email = '$email' AND id != '$staffid'";
            $email_result = mysqli_query($conn, $check_email);
            if (mysqli_num_rows($email_result) > 0) {
                $error = "Email already exists! Please choose a different email.";
            }
        }
        
        if (empty($error)) {
            // Update staff table
            $update_password = !empty($new_password) ? $new_password : $old_password;
            $sql_update = "UPDATE staff SET name='$name', email='$email', password='$update_password' WHERE id='$staffid'";
            $result_update = mysqli_query($conn, $sql_update);
            
            if ($result_update) {
                // Update login table if email or password changed
                if ($email !== $old_email || !empty($new_password)) {
                    $sql_login_update = "UPDATE login SET email='$email', password='$update_password' WHERE email='$old_email' AND usertype='staff'";
                    $result_login_update = mysqli_query($conn, $sql_login_update);
                    
                    if ($result_login_update) {
                        $message = "Profile updated successfully!";
                        // Refresh staff data
                        $sql = "SELECT * FROM staff WHERE id = '$staffid'";
                        $result = mysqli_query($conn, $sql);
                        $staff = mysqli_fetch_assoc($result);
                    } else {
                        $error = "Error updating login credentials. Please try again.";
                    }
                } else {
                    $message = "Profile updated successfully!";
                    // Refresh staff data
                    $sql = "SELECT * FROM staff WHERE id = '$staffid'";
                    $result = mysqli_query($conn, $sql);
                    $staff = mysqli_fetch_assoc($result);
                }
            } else {
                $error = "Error updating profile. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile | Maison De Shine</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #333;
        }

        .nav {
            background-color: #1a3250;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        nav h1 {
            font-size: 22px;
            color: white;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            color: #ffd43b;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .profile-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-header h2 {
            color: #1a3250;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .profile-header p {
            color: #666;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1a3250;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .password-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .password-section h3 {
            color: #1a3250;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .btn {
            background: #1a3250;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        .btn:hover {
            background: #0f1f35;
        }

        .btn-secondary {
            background: #6c757d;
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .profile-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .profile-info h3 {
            color: #1a3250;
            margin-bottom: 15px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: #333;
        }

        .info-value {
            color: #666;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .nav {
                padding: 0 20px;
            }
            
            nav ul li {
                margin-left: 10px;
            }
            
            nav ul li a {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="nav">
        <h1>Staff Profile</h1>
        <ul>
            <li><a href="staffdashboard.php">Dashboard</a></li>
            <li><a href="manageproduct.php">Manage Products</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="manage_slots.php">Manage Slots</a></li>
            <li><a href="manage_services.php">Manage Services</a></li>
            <li><a href="manage_bookings.php">Manage Bookings</a></li>
            <li><a href="staff_profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <!-- Current Profile Information -->
        <div class="profile-card">
            <div class="profile-header">
                <h2>My Profile</h2>
                <p>View and update your staff information</p>
            </div>

            <div class="profile-info">
                <h3>Current Information</h3>
                <div class="info-item">
                    <span class="info-label">Name:</span>
                    <span class="info-value"><?php echo htmlspecialchars($staff['name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($staff['email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="info-value" style="color: #28a745; font-weight: 500;"><?php echo ucfirst($staff['status']); ?></span>
                </div>
            </div>
        </div>

        <!-- Update Profile Form -->
        <div class="profile-card">
            <div class="profile-header">
                <h2>Update Profile</h2>
                <p>Modify your staff information below</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($staff['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($staff['email']); ?>" required>
                    </div>
                </div>

                <div class="password-section">
                    <h3>Change Password (Optional)</h3>
                    <p style="color: #666; margin-bottom: 20px; font-size: 14px;">Leave password fields empty if you don't want to change your password.</p>
                    
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                    </div>
                </div>

                <button type="submit" name="update_profile" class="btn">Update Profile</button>
                <a href="staffdashboard.php" class="btn btn-secondary" style="text-decoration: none; display: block; text-align: center;">Back to Dashboard</a>
            </form>
        </div>
    </div>

    <script>
        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (newPassword !== confirmPassword && confirmPassword !== '') {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });

        document.getElementById('new_password').addEventListener('input', function() {
            const confirmPassword = document.getElementById('confirm_password');
            if (confirmPassword.value !== '') {
                confirmPassword.dispatchEvent(new Event('input'));
            }
        });
    </script>
</body>
</html>
