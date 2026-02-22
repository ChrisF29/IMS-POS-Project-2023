<?php
session_start();
include "header.php"; // Include the header file
include "connection.php";
include "functions.php";
$user_data = check_login($conn);

$message = ""; // Initialize an empty message variable

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $contactnum = $_POST['contactnum'];
    $address = $_POST['address'];
    $status = $_POST['status'];

    // Check if contact number is a positive number
    if ($contactnum > 0) {
        $insertsql = "INSERT INTO suppliers(name, contactnum, address, status) VALUES ('$name', '$contactnum', '$address', '$status')";

        // Database operation
        if ($conn->query($insertsql) === TRUE) {
            $message = "Supplier added successfully"; // Success message
        } else {
            $message = "Error: " . $conn->error; // Error message
        }
    } else {
        $message = "Please enter a valid contact number."; // Error message for negative numbers
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Supplier</title>
    <!-- Include CSS if needed -->
</head>
<body>
    <div class="container mt-5"> 
        <div class="form-container">
            <h2 class="mb-4">Add Supplier</h2>
            <form id="supplierForm" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="mb-3">
                    <label for="exampleInputName" class="form-label">Supplier Name</label>
                    <input type="text" name="name" class="form-control" id="exampleInputName" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputContact" class="form-label">Contact Number</label>
                    <input type="number" name="contactnum" class="form-control" id="exampleInputContact" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputAddress" class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" id="exampleInputAddress" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputStatus" class="form-label">Status</label>
                    <select name="status" class="form-control" id="exampleInputStatus" required>
                        <option value="active">Active</option>
                        <option value="not active">Not Active</option>
                    </select>
                </div>
                <!-- Notification -->
                <div class="notification success-message" id="notification">
                    <?php echo $message; ?>
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
            </form>
        </div>
    </div>

    <!-- Include JavaScript if needed -->
</body>
</html>
