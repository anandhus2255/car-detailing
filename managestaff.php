<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="login.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff | Maison De Shine</title>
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
            min-height: 100vh;
        }

        .nav {
            background-color: #1a3250;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            margin-bottom: 40px;
        }

        .nav h1 {
            font-size: 22px;
            color: white;
            font-weight: 600;
        }

        .navi {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        .navi li a {
            text-decoration: none;
            color: white;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .navi li a:hover {
            color: #ffd43b;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            color: #1a3250;
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-header p {
            color: #666;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: #fafbfc;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1a3250;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(26, 50, 80, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }

        .btn {
            background: #1a3250;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn:hover {
            background: #0f1f35;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 50, 80, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .table-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        .table-header {
            margin-bottom: 20px;
        }

        .table-header h3 {
            color: #1a3250;
            font-size: 24px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }

        table th {
            background-color: #1a3250;
            color: white;
            padding: 15px 12px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }

        table tr:hover {
            background-color: #f8f9fa;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            min-width: 70px;
        }

        .btn-block {
            background-color: #dc3545;
            color: white;
        }

        .btn-block:hover {
            background-color: #c82333;
            transform: translateY(-1px);
        }

        .btn-unblock {
            background-color: #28a745;
            color: white;
        }

        .btn-unblock:hover {
            background-color: #218838;
            transform: translateY(-1px);
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
        }

        .status-blocked {
            background-color: #f8d7da;
            color: #721c24;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            font-weight: 500;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-weight: 500;
        }

        .required {
            color: #dc3545;
        }

        .form-note {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #1a3250;
        }

        .form-note p {
            color: #1565c0;
            font-size: 14px;
            margin: 0;
        }

        @media (max-width: 768px) {
            .nav {
                padding: 0 20px;
                flex-direction: column;
                height: auto;
                padding: 15px 20px;
            }

            .navi {
                margin-top: 15px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .navi li a {
                font-size: 14px;
                padding: 6px 10px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 0 15px;
            }

            .form-card, .table-container {
                padding: 25px;
            }

            .form-header h2 {
                font-size: 24px;
            }

            .table-container {
                padding: 15px;
            }

            table {
                font-size: 12px;
            }

            table th, table td {
                padding: 8px 6px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }

            .btn-action {
                font-size: 11px;
                padding: 4px 8px;
            }
        }

        @media (max-width: 480px) {
            .navi {
                gap: 10px;
            }

            .navi li a {
                font-size: 12px;
                padding: 5px 8px;
            }
        }
    </style>
</head>

<body>
<nav class="nav">
        <h1 class="obj">Admindashboard</h1>
        <ul class="navi">
            <li > <a href="admindashboard.php">Dashboard</a></li>
            <li > <a href="manageuser.php">Manage user</a></li>
            <!-- <li> <a href="managestaff.php">Manage staff</a></li> -->
            <li> <a href="admin_manage_slots.php">Manage Slots</a></li>
            <li> <a href="admin_manage_services.php">Manage Services</a></li>
            <li> <a href="admin_manage_bookings.php">Manage Bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

    <div class="container">
        <!-- Add Staff Form -->
        <div class="form-card">
            <div class="form-header">
                <h2>Add New Staff</h2>
                <p>Register a new staff member to the system</p>
            </div>

            <div class="form-note">
                <p><strong>Note:</strong> New staff members will be able to access the staff dashboard and manage products, orders, and bookings.</p>
            </div>

            <form method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" placeholder="Enter staff name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="Enter email address" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="text" id="phone" name="phone" placeholder="Enter phone number" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit" name="submit" class="btn">Add Staff Member</button>
            </form>
        </div>

        <!-- Staff Management Table -->
        <div class="table-container">
            <div class="table-header">
                <h3>Staff Management</h3>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include('db.php');
                    $sql = "SELECT * FROM register";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                            $id = $data['id'];
                            $status = strtolower($data['status']);
                            $statusClass = ($status === 'active') ? 'status-active' : 'status-blocked';
                            $statusText = ucfirst($status);
                            
                            echo "<tr>
                                <td>{$data['id']}</td>
                                <td>{$data['name']}</td>
                                <td>{$data['email']}</td>
                                <td>{$data['number']}</td>
                                <td><span class='status-badge $statusClass'>$statusText</span></td>
                                <td>
                                    <div class='action-buttons'>
                                        <form method='POST' style='display:inline;'>
                                            <button type='submit' name='block' value='$id' class='btn-action btn-block'>Block</button>
                                        </form>
                                        <form method='POST' style='display:inline;'>
                                            <button type='submit' name='unblock' value='$id' class='btn-action btn-unblock'>Unblock</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; padding: 40px; color: #666;'>No staff members found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value.trim();
            
            // Validate name
            if (name.length < 2) {
                e.preventDefault();
                alert('Name must be at least 2 characters long');
                return false;
            }
            
            // Validate email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return false;
            }
            
            // Validate phone
            const phoneRegex = /^[0-9+\-\s()]+$/;
            if (!phoneRegex.test(phone) || phone.length < 10) {
                e.preventDefault();
                alert('Please enter a valid phone number (at least 10 digits)');
                return false;
            }
            
            // Validate password
            if (password.length < 4) {
                e.preventDefault();
                alert('Password must be at least 4 characters long');
                return false;
            }
        });

        // Auto-format name input (capitalize first letter of each word)
        document.getElementById('name').addEventListener('input', function(e) {
            let value = e.target.value;
            value = value.replace(/\b\w/g, l => l.toUpperCase());
            e.target.value = value;
        });

        // Auto-format phone input (allow only numbers, spaces, dashes, parentheses, and plus)
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value;
            // Remove any characters that are not numbers, spaces, dashes, parentheses, or plus
            value = value.replace(/[^0-9+\-\s()]/g, '');
            e.target.value = value;
        });

        // Confirm actions for block/unblock
        document.querySelectorAll('.btn-action').forEach(button => {
            button.addEventListener('click', function(e) {
                const action = this.textContent.toLowerCase();
                const confirmed = confirm(`Are you sure you want to ${action} this user?`);
                
                if (!confirmed) {
                    e.preventDefault();
                }
            });
        });

        // Auto-refresh page after successful operations
        if (window.location.search.includes('success=1')) {
            setTimeout(() => {
                window.location.href = window.location.pathname;
            }, 3000);
        }
    </script>
</body>

</html>

<?php
include('db.php');

$message = "";
$error = "";

// Handle staff registration
if (isset($_POST['submit'])) {
    // Sanitize input data
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } elseif (strlen($password) < 4) {
        $error = "Password must be at least 4 characters long!";
    } elseif (!preg_match('/^[0-9+\-\s()]+$/', $phone)) {
        $error = "Please enter a valid phone number!";
    } else {
        // Check if email already exists in staff table
        $check_email = "SELECT * FROM staff WHERE email = '$email'";
        $email_result = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($email_result) > 0) {
            $error = "Email already exists! Please choose a different email.";
        } else {
            // Insert into staff table
            $sql = "INSERT INTO `staff`(`name`, `email`, `password`) VALUES ('$name', '$email', '$password')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                // Insert into login table
                $loginsql = "INSERT INTO `login`(`password`, `email`, `usertype`) VALUES ('$password', '$email', 'staff')";
                $resultlogin = mysqli_query($conn, $loginsql);

                if ($resultlogin) {
                    // Also insert into register table for consistency (since the table shows register data)
                    $register_sql = "INSERT INTO `register`(`name`, `email`, `number`, `password`, `status`) VALUES ('$name', '$email', '$phone', '$password', 'active')";
                    $register_result = mysqli_query($conn, $register_sql);
                    
                    if ($register_result) {
                        $message = "Staff member added successfully!";
                        // Clear form data
                        $name = $email = $phone = "";
                    } else {
                        $error = "Staff added but failed to create user profile. Please contact administrator.";
                    }
                } else {
                    $error = "Failed to create login credentials. Please try again.";
                    // Delete from staff table if login creation fails
                    mysqli_query($conn, "DELETE FROM staff WHERE email = '$email'");
                }
            } else {
                $error = "Failed to add staff member. Please try again.";
            }
        }
    }
}

// Handle user blocking/unblocking
if (isset($_POST['block'])) {
    $id = mysqli_real_escape_string($conn, $_POST['block']);
    $update_result = mysqli_query($conn, "UPDATE register SET status='blocked' WHERE id='$id'");
    
    if ($update_result) {
        $message = "User blocked successfully!";
    } else {
        $error = "Failed to block user. Please try again.";
    }
}

if (isset($_POST['unblock'])) {
    $id = mysqli_real_escape_string($conn, $_POST['unblock']);
    $update_result = mysqli_query($conn, "UPDATE register SET status='active' WHERE id='$id'");
    
    if ($update_result) {
        $message = "User unblocked successfully!";
    } else {
        $error = "Failed to unblock user. Please try again.";
    }
}

// Display messages
if (!empty($message)) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'success-message';
            messageDiv.textContent = '$message';
            document.querySelector('.form-card').insertBefore(messageDiv, document.querySelector('form'));
        });
    </script>";
}

if (!empty($error)) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.textContent = '$error';
            document.querySelector('.form-card').insertBefore(errorDiv, document.querySelector('form'));
        });
    </script>";
}
?>
