<?php
session_start();
ob_start();
include "functions.php";
include "header.php";
include "connection.php";

$user_data = check_login($conn);

if (isset($_SESSION['delete_message'])) {
    echo '<div class="alert alert-success delete-notification fade-in-out">Purchase order deleted successfully.</div>';
    unset($_SESSION['delete_message']);
}

if (isset($_SESSION['update_message'])) {
    echo '<div class="alert alert-success update-notification fade-in-out">Purchase order updated successfully.</div>';
    unset($_SESSION['update_message']);
}

if (isset($_SESSION['add_message'])) {
    echo '<div class="alert alert-success add-notification fade-in-out">Purchase order added successfully.</div>';
    unset($_SESSION['add_message']);
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM purchase_order WHERE supp_name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM purchase_order ORDER BY date DESC";
}
$result = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_confirm']) && $_POST['add_confirm'] === 'true') {
        $supp_name = $_POST['supp_name'];
        $material = $_POST['material'];
        $unitcost = $_POST['unitcost'];
        $quantity = $_POST['quantity'];
        $total = $unitcost * $quantity;
        $status = $_POST['status'];
        $date = date('Y-m-d H:i:s');

        $insertsql = "INSERT INTO purchase_order (supp_name, material, unitcost, quantity, total, status, date) VALUES ('$supp_name', '$material', '$unitcost', '$quantity', '$total', '$status', '$date')";
        if ($conn->query($insertsql) === TRUE) {
            $_SESSION['add_message'] = "Purchase order added successfully.";
            echo '<script>showNotification("success", "Purchase order added successfully.");</script>';
        } else {
            $_SESSION['add_message'] = "Error: " . $conn->error;
            echo '<script>showNotification("error", "Error: ' . $conn->error . '");</script>';
        }
        header('Location: purchase_order.php');
        exit();
    } elseif (isset($_POST['update_confirm']) && $_POST['update_confirm'] === 'true') {
        $update_id = $_POST['update_id'];
        $supp_name = $_POST['update_supp_name'];
        $material = $_POST['update_material'];
        $unitcost = $_POST['update_unitcost'];
        $quantity = $_POST['update_quantity'];
        $total = $unitcost * $quantity;
        $status = $_POST['update_status'];

        $update_query = "UPDATE purchase_order SET supp_name='$supp_name', material='$material', unitcost='$unitcost', quantity='$quantity', total='$total', status='$status' WHERE id = '$update_id'";
        if ($conn->query($update_query) === TRUE) {
            $_SESSION['update_message'] = "Purchase order updated successfully.";
            echo '<script>showNotification("success", "Purchase order updated successfully.");</script>';
        } else {
            $_SESSION['update_message'] = "Failed to update purchase order.";
            echo '<script>showNotification("error", "Failed to update purchase order.");</script>';
        }
        header('Location: purchase_order.php');
        exit();
    } elseif (isset($_POST['delete_confirm']) && $_POST['delete_confirm'] === 'true') {
        $remove_id = $_POST['delete_id'];
        $conn->query("DELETE FROM purchase_order WHERE id = '$remove_id'");
        $_SESSION['delete_message'] = "Purchase order deleted successfully.";
        echo '<script>showNotification("success", "Purchase order deleted successfully.");</script>';
        header('Location: purchase_order.php');
        exit();
    }
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Purchase Order Management</title>
    <style>
    /* Styles for modal and notification */
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
        padding: 20px;
        box-sizing: border-box;
    }

    .modal-content {
        background-color: #fff;
        border-radius: 10px;
        padding: 30px;
        border: 1px solid #ccc;
        width: 50%;
        max-width: 600px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        animation: slideDown 0.3s ease-out;
        margin: auto;
        position: relative;
        top: 10%;
    }

    .close {
        color: #aaa;
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }

    .modal h2 {
        margin-top: 0;
        font-size: 24px;
        text-align: center;
    }

    .modal .form-group {
        margin-bottom: 15px;
    }

    .modal .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .modal .form-group input,
    .modal .form-group select {
        width: 100%;
        padding: 10px;
        box-sizing: border-box;
    }

    .modal button {
        display: block;
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        border: none;
        color: white;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
        margin-top: 10px;
    }

    .modal button:hover {
        background-color: #218838;
    }

    .alert {
        position: fixed;
        top: 20%;
        left: 50%;
        transform: translate(-50%, -0%);
        z-index: 9999;
        opacity: 1;
        transition: opacity 0.5s ease-in-out;
    }

    .fade-in-out {
        animation: fadeInOut 6s forwards;
    }

    @keyframes fadeInOut {
        0% {
            opacity: 0;
        }
        10% {
            opacity: 1;
        }
        90% {
            opacity: 1;
        }
        100% {
            opacity: 0;
        }
    }

    /* Other styles as needed */
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 10px 20px;
        border-radius: 5px;
        color: #fff;
        font-weight: bold;
        z-index: 9999;
    }

    .success {
        background-color: #28a745;
    }

    .error {
        background-color: #dc3545;
    }

    .fade-out {
        animation: fadeOut 2s forwards;
    }

    @keyframes fadeOut {
        0% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            visibility: hidden;
        }
    }

    /* Status dropdown background colors */
    .status-pending {
        background-color: #fff3cd;
    }

    .status-completed {
        background-color: #d4edda;
    }

    .status-cancelled {
        background-color: #f8d7da;
    }
</style>
</head>
<body>
<body>
<div class="container">
    <h2>Purchase Order Management</h2>
    <!-- Search Form -->
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="mb-3">
        <input type="text" name="search" placeholder="Search by Supplier Name" class="form-control" style="width: 300px; display: inline-block;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    <!-- Add Purchase Order Button -->
    <button id="addPurchaseOrderBtn" class="btn btn-success">Add Purchase Order</button>
    <!-- Purchase Order Table -->

    <table class="table table-striped" style="width: 98%;" >
        <thead>
        <tr>
            <th scope="col">Supplier Name</th>
            <th scope="col">Materials</th>
            <th scope="col">Unit Cost</th>
            <th scope="col">Quantity</th>
            <th scope="col">Total</th>
            <th scope="col">Status</th>
            <th scope="col">Date</th>
            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $statusClass = '';
                if ($row['status'] === 'pending') {
                    $statusClass = 'status-pending';
                } elseif ($row['status'] === 'completed') {
                    $statusClass = 'status-completed';
                } elseif ($row['status'] === 'cancelled') {
                    $statusClass = 'status-cancelled';
                }
                ?>
                <tr data-id="<?php echo $row['id']; ?>">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="update-form">
                        <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="update_confirm" value="true">
                        <td>
                            <select name="update_supp_name" class="form-control">
                                <?php
                                $supplier_sql = "SELECT name FROM suppliers";
                                $supplier_result = $conn->query($supplier_sql);
                                while ($supplier_row = $supplier_result->fetch_assoc()) {
                                    $selected = $row['supp_name'] == $supplier_row['name'] ? 'selected' : '';
                                    echo "<option value='". $supplier_row['name']. "' $selected>". $supplier_row['name']. "</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td><input type="text" name="update_material" value="<?php echo $row['material']; ?>" class="form-control"></td>
                        <td><input type="number" step="0.01" name="update_unitcost" value="<?php echo $row['unitcost']; ?>" class="form-control"></td>
                        <td><input type="number" name="update_quantity" value="<?php echo $row['quantity']; ?>" class="form-control" style="width: 70%;"></td>
                        <td><?php echo $row['total']; ?></td>
                        <td>
                            <select name="update_status" class="form-control <?php echo $statusClass; ?>">
                                <option value="pending" <?php echo $row['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="completed" <?php echo $row['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $row['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
                            <div class="btn-group" role="group" aria-label="Actions">
                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="update-form" style="display: inline-block;">
                                    <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="update_confirm" value="true">
                                    <button type="submit" class="btn btn-primary btn-rectangular" style="margin-right: 5px;">Update</button>
                                </form>
                                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="delete-form" style="display: inline-block;">
                                    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="delete_confirm" value="true">
                                    <button type="submit" class="btn btn-danger btn-rectangular" onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </form>
                </tr>
                <?php
            }            
        } else {
            echo "<tr><td colspan='8'>No purchase orders found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<!-- Add Purchase Order Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Add Purchase Order</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <input type="hidden" name="add_confirm" value="true">
            <div class="form-group">
                <label for="supp_name">Supplier Name:</label>
                <select name="supp_name" id="supp_name" class="form-control" required>
                    <?php
                    $supplier_sql = "SELECT name FROM suppliers";
                    $supplier_result = $conn->query($supplier_sql);
                    while ($supplier_row = $supplier_result->fetch_assoc()) {
                        echo "<option value='" . $supplier_row['name'] . "'>" . $supplier_row['name'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="material">Materials:</label>
                <input type="text" name="material" id="material" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="unitcost">Unit Cost:</label>
                <input type="number" step="0.01" name="unitcost" id="unitcost" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" name="quantity" id="quantity" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Purchase Order</button>
        </form>
    </div>
</div>
<!-- JavaScript section -->
<script>
    // JavaScript for modal
    var modal = document.getElementById('addModal');
    var btn = document.getElementById("addPurchaseOrderBtn");
    var span = document.getElementsByClassName("close")[0];

    btn.onclick = function() {
        modal.style.display = "block";
    }

    span.onclick = function() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // JavaScript for notifications
    function showNotification(type, message) {
        var notification = document.createElement("div");
        notification.textContent = message;
        notification.classList.add("notification", type);
        document.body.appendChild(notification);

        setTimeout(function() {
            notification.classList.add("fade-out");
            setTimeout(function() {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

</script>
</body>
</html>

