<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="login.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Maison De Shine</title>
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

        .navi li {
            position: relative;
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

        .navi li:not(:has(a)) {
            color: #ffd43b;
            font-weight: 500;
            padding: 8px 12px;
        }

        .container {
            max-width: 600px;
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
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-label {
            display: block;
            padding: 12px 15px;
            border: 2px dashed #1a3250;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #f8f9ff;
            color: #1a3250;
            font-weight: 500;
        }

        .file-input-label:hover {
            background-color: #1a3250;
            color: white;
        }

        .file-input-label.has-file {
            background-color: #d4edda;
            border-color: #28a745;
            color: #155724;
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

            .form-card {
                padding: 25px;
            }

            .form-header h2 {
                font-size: 24px;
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
        <h1 class="obj">Staffdashboard</h1>
        <ul class="navi">
            <li><a href="staffdashboard.php">Home</a></li>
            <li> <a href="staffdashboard.php">Dashboard</a></li>
            <li> <a href="manageproduct.php">Manage product</a></li>
            <li> <a href="view_orders.php">View order</a></li>
            <li> <a href="manage_slots.php">Manage Slots</a></li>
            <li> <a href="manage_services.php">Manage Services</a></li>
            <li> <a href="manage_bookings.php">Manage bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2>Add New Product</h2>
                <p>Fill in the details below to add a new product to the store</p>
            </div>

            <div class="form-note">
                <p><strong>Note:</strong> Please ensure all fields are filled correctly. Product images should be in JPG, PNG, or WEBP format.</p>
            </div>

            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Product Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" placeholder="Enter product name" value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="detail">Product Description <span class="required">*</span></label>
                    <input type="text" id="detail" name="detail" placeholder="Enter product details" value="<?php echo isset($detail) ? htmlspecialchars($detail) : ''; ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price <span class="required">*</span></label>
                        <input type="text" id="price" name="price" placeholder="Enter price" value="<?php echo isset($price) ? htmlspecialchars($price) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity <span class="required">*</span></label>
                        <input type="text" id="quantity" name="quantity" placeholder="Enter quantity" value="<?php echo isset($quantity) ? htmlspecialchars($quantity) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="brand">Brand <span class="required">*</span></label>
                    <input type="text" id="brand" name="brand" placeholder="Enter brand name" value="<?php echo isset($brand) ? htmlspecialchars($brand) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="image">Product Image <span class="required">*</span></label>
                    <div class="file-input-wrapper">
                        <input type="file" id="image" name="image" accept="image/*" required>
                        <label for="image" class="file-input-label" id="file-label">
                            📁 Choose Product Image
                        </label>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn">Add Product</button>
            </form>
        </div>
    </div>

    <script>
        // File input handling
        document.getElementById('image').addEventListener('change', function(e) {
            const fileLabel = document.getElementById('file-label');
            const file = e.target.files[0];
            
            if (file) {
                fileLabel.textContent = `📁 ${file.name}`;
                fileLabel.classList.add('has-file');
            } else {
                fileLabel.textContent = '📁 Choose Product Image';
                fileLabel.classList.remove('has-file');
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const price = document.getElementById('price').value;
            const quantity = document.getElementById('quantity').value;
            
            // Validate price is numeric
            if (price && isNaN(price)) {
                e.preventDefault();
                alert('Please enter a valid price (numbers only)');
                return false;
            }
            
            // Validate quantity is numeric
            if (quantity && isNaN(quantity)) {
                e.preventDefault();
                alert('Please enter a valid quantity (numbers only)');
                return false;
            }
        });

        // Auto-format price input
        document.getElementById('price').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9.]/g, '');
            e.target.value = value;
        });

        // Auto-format quantity input
        document.getElementById('quantity').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = value;
        });
    </script>
</body>

</html>

<?php
include('db.php');

$message = "";
$error = "";

if (isset($_POST['submit'])) {
    // Sanitize input data
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $detail = mysqli_real_escape_string($conn, trim($_POST['detail']));
    $price = mysqli_real_escape_string($conn, trim($_POST['price']));
    $quantity = mysqli_real_escape_string($conn, trim($_POST['quantity']));
    $brand = mysqli_real_escape_string($conn, trim($_POST['brand']));

    // Validation
    if (empty($name) || empty($detail) || empty($price) || empty($quantity) || empty($brand)) {
        $error = "All fields are required!";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Please enter a valid price!";
    } elseif (!is_numeric($quantity) || $quantity <= 0) {
        $error = "Please enter a valid quantity!";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please select a valid image file!";
    } else {
        // File upload handling
        $imageName = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageSize = $_FILES['image']['size'];
        $imageType = $_FILES['image']['type'];
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!in_array($imageType, $allowedTypes)) {
            $error = "Please upload a valid image file (JPG, PNG, or WEBP)!";
        } elseif ($imageSize > 5 * 1024 * 1024) { // 5MB limit
            $error = "Image file size should be less than 5MB!";
        } else {
            // Generate unique filename
            $fileExtension = pathinfo($imageName, PATHINFO_EXTENSION);
            $uniqueName = uniqid() . '_' . time() . '.' . $fileExtension;
            $folder = "product_images/" . $uniqueName;

            if (move_uploaded_file($imageTmp, $folder)) {
                $sql = "INSERT INTO products (name, detail, price, image, quantity, brand) 
                        VALUES ('$name', '$detail', '$price', '$folder', '$quantity', '$brand')";

                $result = mysqli_query($conn, $sql);

                if ($result) {
                    $message = "Product added successfully!";
                    // Clear form data
                    $name = $detail = $price = $quantity = $brand = "";
                } else {
                    $error = "Failed to add product to database. Please try again.";
                    // Delete uploaded file if database insert fails
                    if (file_exists($folder)) {
                        unlink($folder);
                    }
                }
            } else {
                $error = "Failed to upload image. Please try again.";
            }
        }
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
