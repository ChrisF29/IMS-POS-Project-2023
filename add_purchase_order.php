<?php
ob_start();
session_start();
include "header.php";
include "functions.php";
include "connection.php";

$user_data = check_login($conn);

$message = ""; // Initialize an empty message variable

// Retrieve supplier names from the suppliers table
$supplier_query = "SELECT id, name FROM suppliers";
$supplier_result = $conn->query($supplier_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supp_name = $_POST['supp_name'];
    $material = $_POST['material'];
    $unitcost = $_POST['unitcost'];
    $quantity = $_POST['quantity'];
    $total = $unitcost * $quantity;
    $status = $_POST['status'];
    $date = date('Y-m-d H:i:s'); // Get the current date and time

    // Check if unit cost and quantity are positive numbers
    if ($unitcost > 0 && $quantity > 0) {
        $insertsql = "INSERT INTO purchase_order (supp_name, material, unitcost, quantity, total, status, date) VALUES ('$supp_name', '$material', '$unitcost', '$quantity', '$total', '$status', '$date')";
        if ($conn->query($insertsql) === TRUE) {
            $_SESSION['add_message'] = "Purchase order added successfully.";
            header('Location: purchase_order.php');
            exit();
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Please enter valid unit cost and quantity.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Purchase Order</title>
    <!-- Include CSS if needed -->
    <script>
        function calculateTotal() {
            var unitcost = parseFloat(document.getElementById('exampleInputUnitCost').value) || 0;
            var quantity = parseInt(document.getElementById('exampleInputQuantity').value) || 0;
            var total = unitcost * quantity;
            document.getElementById('totalDisplay').innerText = total.toFixed(2);
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <div class="form-container">
            <h2 class="mb-4">Add Purchase Order</h2>
            <?php if ($message): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="mb-3">
                    <label for="exampleInputSupplierName" class="form-label">Supplier Name</label>
                    <select name="supp_name" class="form-control" id="exampleInputSupplierName" required>
                        <option value="">Select a supplier</option>
                        <?php
                        if ($supplier_result->num_rows > 0) {
                            while ($row = $supplier_result->fetch_assoc()) {
                                echo '<option value="' . $row['name'] . '">' . $row['name'] . '</option>';
                            }
                        } else {
                            echo '<option value="">No suppliers found</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="exampleInputMaterial" class="form-label">Material</label>
                    <input type="text" name="material" class="form-control" id="exampleInputMaterial" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputUnitCost" class="form-label">Unit Cost</label>
                    <input type="number" step="0.01" name="unitcost" class="form-control" id="exampleInputUnitCost" oninput="calculateTotal()" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputQuantity" class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" id="exampleInputQuantity" oninput="calculateTotal()" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputTotal" class="form-label">Total</label>
                    <div id="totalDisplay" class="form-control">0.00</div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputStatus" class="form-label">Status</label>
                    <select name="status" class="form-control" id="exampleInputStatus" required>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
            </form>
        </div>
    </div>

    <!-- Include JavaScript if needed -->
</body>
</html>
