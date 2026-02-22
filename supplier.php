<?php
session_start();
ob_start();
include "functions.php";
include "header.php";
include "connection.php";

$user_data = check_login($conn);

if (isset($_SESSION['delete_message'])) {
    echo '<div class="alert alert-success delete-notification fade-in-out notification">Supplier deleted successfully</div>';
    unset($_SESSION['delete_message']);
}

if (isset($_SESSION['update_message'])) {
    echo '<div class="alert alert-success update-notification fade-in-out notification">Supplier updated successfully</div>';
    unset($_SESSION['update_message']);
}

if (isset($_SESSION['add_message'])) {
    echo '<div class="alert alert-success add-notification fade-in-out notification">Supplier added successfully</div>';
    unset($_SESSION['add_message']);
}


if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM suppliers WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM suppliers ORDER BY name";
}
$result = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_confirm']) && $_POST['add_confirm'] === 'true') {
        $name = $_POST['name'];
        $contactnum = $_POST['contactnum'];
        $address = $_POST['address'];
        $status = $_POST['status'];

        $insertsql = "INSERT INTO suppliers (name, contactnum, address, status) VALUES ('$name', '$contactnum', '$address', '$status')";
        if ($conn->query($insertsql) === TRUE) {
            $_SESSION['add_message'] = "Supplier added successfully.";
        } else {
            $_SESSION['add_message'] = "Error: " . $conn->error;
        }
        header('Location: supplier.php');
        exit();
    } elseif (isset($_POST['update_confirm']) && $_POST['update_confirm'] === 'true') {
        $update_id = $_POST['update_id'];
        $name = $_POST['update_name'];
        $contactnum = $_POST['update_contactnum'];
        $address = $_POST['update_address'];
        $status = $_POST['update_status'];

        $update_query = "UPDATE `suppliers` SET name='$name', contactnum='$contactnum', address='$address', status='$status' WHERE id = '$update_id'";
        if ($conn->query($update_query) === TRUE) {
            $_SESSION['update_message'] = "Supplier updated successfully.";
        } else {
            $_SESSION['update_message'] = "Failed to update supplier.";
        }
        header('Location: supplier.php');
        exit();
    } elseif (isset($_POST['delete_confirm']) && $_POST['delete_confirm'] === 'true') {
        $remove_id = $_POST['delete_id'];
        $conn->query("DELETE FROM `suppliers` WHERE id = '$remove_id'");
        $_SESSION['delete_message'] = "Supplier deleted successfully.";
        header('Location: supplier.php');
        exit();
    }
}

ob_end_flush();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Supplier Management</title>
    <style>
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

        .btn-small {
            font-size: 14px;
            padding: 6px 12px;
        }

        .btn-group button {
            border-radius: 0;
            margin-right: 5px;
            padding-right: 10px;
        }

        th:last-child,
        td:last-child {
            width: 100px;
        }

        .curved-button {
            border-radius: 20px;
        }

        .notification {
            position: fixed;
            top: 15%;
            left: 50%;
            transform: translate(-50%, -10%);
            z-index: 9999;
            background-color:#4CAF50;
            padding: 20px;
            color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            opacity: 1;
            transition: opacity 0.5s ease-in-out;
        }

        .notification.hidden {
            opacity: 0;
        }

        .status-active {
             background-color: #d4edda;
        }

        .status-inactive {
           background-color: #f8d7da;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Supplier Management</h2>
    <a href="#" id="addSupplierBtn" class="btn btn-success" style="margin-bottom: 10px;">Add Supplier</a>

    <table class="table table-striped">
        <thead>
        <tr>
            <th scope="col">Supplier Name</th>
            <th scope="col">Contact Number</th>
            <th scope="col">Address</th>
            <th scope="col">Status</th>
            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr data-id="<?php echo $row['id']; ?>">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="update-form">
                        <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="update_confirm" value="true">
                        <td><input type="text" name="update_name" value="<?php echo $row['name']; ?>" class="form-control"></td>
                        <td><input type="text" name="update_contactnum" value="<?php echo $row['contactnum']; ?>" class="form-control"></td>
                        <td><input type="text" name="update_address" value="<?php echo $row['address'];?>" class="form-control"></td>
                        <td>
                            <select name="update_status" class="form-control status-dropdown">
                                <option value="active" <?php echo $row['status'] === 'active'? 'selected' : '';?>>Active</option>
                                <option value="not active" <?php echo $row['status'] === 'not active'? 'selected' : '';?>>Not Active</option>
                            </select>
                        </td>
                        <td>
                            <button type="submit" class="btn btn-primary" style="margin-right: 5px; border-radius: 5px;">Update</button>
                        </td>
                    </form>
                    <td>
                        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" class="delete-form" style="display: inline;">
                            <input type="hidden" name="delete_id" value="<?php echo $row['id'];?>">
                            <input type="hidden" name="delete_confirm" value="true">
                            <button type="submit" class="btn btn-danger" style="border-radius: 5px;">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5'>No suppliers found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<div id="addSupplierModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Add Supplier</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <input type="hidden" name="add_confirm" value="true">
            <div class="form-group">
                <label for="add_name">Supplier Name:</label>
                <input type="text" name="name" id="add_name" required>
            </div>
            <div class="form-group">
                <label for="add_contactnum">Contact Number:</label>
                <input type="text" name="contactnum" id="add_contactnum" required>
            </div>
            <div class="form-group">
                <label for="add_address">Address:</label>
                <input type="text" name="address" id="add_address" required>
            </div>
            <div class="form-group">
                <label for="add_status">Status:</label>
                <select name="status" id="add_status" class="status-dropdown" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <button type="submit">Add Supplier</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addSupplierModal = document.getElementById('addSupplierModal');
    const addSupplierBtn = document.getElementById('addSupplierBtn');
    const addSupplierCloseBtn = addSupplierModal.querySelector('.close');

    addSupplierBtn.onclick = function() {
        addSupplierModal.style.display = 'block';
    }

    addSupplierCloseBtn.onclick = function() {
        addSupplierModal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == addSupplierModal) {
            addSupplierModal.style.display = 'none';
        }
    }

    var notifications = document.querySelectorAll('.notification');

    notifications.forEach(function(notification) {
        setTimeout(function() {
            notification.classList.add('hidden');
            setTimeout(function() {
                notification.remove();
            }, 300);
        }, 3000);
    });

    var deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            var confirmed = confirm("Are you sure you want to delete this supplier?");
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    var statusDropdowns = document.querySelectorAll('.status-dropdown');
    statusDropdowns.forEach(function(dropdown) {
        dropdown.addEventListener('change', function() {
            updateDropdownColor(dropdown);
        });
        updateDropdownColor(dropdown);
    });

    function updateDropdownColor(dropdown) {
        var selectedOption = dropdown.options[dropdown.selectedIndex];
        if (selectedOption.value === 'active' || selectedOption.value === 'Active') {
            dropdown.classList.add('status-active');
            dropdown.classList.remove('status-inactive');
        } else {
            dropdown.classList.add('status-inactive');
            dropdown.classList.remove('status-active');
        }
    }
});
</script>

</body>
</html>
