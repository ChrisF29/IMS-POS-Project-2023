<?php
session_start();
include "header.php"; // Include the header file
include "connection.php";
include "functions.php";
$user_data = check_login($conn);

$message = ""; // Initialize an empty message variable

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $des = $_POST['des'];
    $unit = $_POST['unit'];
    $price = $_POST['price'];
    $cost = $_POST['cost'];
    $supplier = $_POST['supplier'];

    // Check if unit, price, cost, and price are non-negative numbers
    if ($unit >= 0 && $price >= 0 && $cost >= 0 && $price >= 0) {
        $insertsql = "INSERT INTO product(name, des, unit, price, cost, supplier) VALUES ('$name', '$des', '$unit', '$price', '$cost', '$supplier')";
        $insertsql1 = "INSERT INTO purchase(name, des, unit, price, cost, supplier) VALUES ('$name', '$des', '$unit', '$price', '$cost', '$supplier')";
        
        // Database operation
        if ($conn->query($insertsql1) === TRUE && $conn->query($insertsql) === TRUE) {
            $message = "Product added successfully"; // Success message
        } else {
            $message = "Error: " . $conn->error; // Error message
        }
    } else {
        $message = "Please enter non-negative numbers for Unit, Price, Cost, and Price."; // Error message for negative numbers
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        .navbar {
            position: fixed; /* Fixed position */
            top: 0; /* Position at the top of the viewport */
            left: 0; /* Position at the left edge of the viewport */
            width: 100%; /* Full width */
            z-index: 1000; /* Ensure the navbar stays on top */
            background-color: #EF9090; /* Navbar background color */
            margin-bottom: 10px; /* Add margin to create space between header and content */
        }

        .navbar-brand {
            font-weight: bold;
            color: #fff; /* Navbar brand text color */
        }

        .navbar-toggler {
            border-color: #fff; /* Navbar toggler color */
        }

        .nav-item-container {
            padding: 10px 15px;
            transition: background-color 0.3s, opacity 0.3s;
            border-radius: 0; /* Remove border-radius */
            text-align: center; /* Center align text */
            min-width: 100px; /* Minimum width for the container */
        }

        .nav-item-container:hover {
            background-color: #D07979; /* Change color on hover */
            box-shadow: 5px 5px 10px rgba(0,0,0,0.5); /* Add shadow on hover */
        }

        .nav-link {
            color: #fff !important;
            text-decoration: none;
        }

        .notification {      
            color: White;
            display: none; /* Initially hide the notification */
        }

        .form-container {
            max-width: 500px;
            margin: auto;
            position: relative; /* Make the container position relative */
        }

        .btn-primary {
            width: 100%;
        }

        /* Style for success message */
        .success-message {
            position: absolute;
            top: 0;
            right: 0;
            font-weight: bold;
            color: green;
            animation: fadeOut 4s ease-in-out forwards; /* Add animation */
            user-select: none;
        }

        @keyframes fadeOut {
            0% { opacity: 1; }
            100% { opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="container mt-5"> 
        <div class="form-container">
            <h2 class="mb-4">Add Product</h2>
            <form id="productForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="mb-3 position-relative"> <!-- Add position-relative class -->
                    <label for="exampleInputName" class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" id="exampleInputName" required>
                    <!-- Notification -->
                    <div class="notification success-message" id="notification">
                        <?php echo $message; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputDes" class="form-label">Description</label>
                    <input type="text" name="des" class="form-control" id="exampleInputDes">
                </div>
                <div class="mb-3">
                    <label for="exampleInputUnit" class="form-label">Unit</label>
                    <input type="number" name="unit" class="form-control" id="exampleInputUnit" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPrice" class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" id="exampleInputPrice" required>
                </div>
                <!-- Additional form fields -->
                <div class="mb-3">
                    <label for="exampleInputCost" class="form-label">Cost</label>
                    <input type="number" name="cost" class="form-control" id="exampleInputCost" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputSupplier" class="form-label">Supplier</label>
                    <input type="text" name="supplier" class="form-control" id="exampleInputSupplier" required>
                </div>
                <!-- Submit button remains the same -->
                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
            </form>
        </div>
    </div>

    <script>
        // Show the notification and fade out after 8 seconds
        window.onload = function() {
            var notification = document.getElementById('notification');
            if (notification.innerHTML.trim() !== "") {
                notification.style.display = 'block';
            }
        };

        // Validate input fields to disallow negative numbers
        document.addEventListener("DOMContentLoaded",function() {
            document.getElementById("productForm").addEventListener("input", function(event) {
                var target = event.target;
                if (target.tagName === "INPUT" && target.type === "number") {
                    if (parseFloat(target.value) < 0) {
                        target.setCustomValidity("Please enter a valid number.");
                    } else {
                        target.setCustomValidity("");
                    }
                }
            });
        });
    </script>
</body>
</html>
