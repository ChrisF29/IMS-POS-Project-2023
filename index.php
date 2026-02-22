<?php
session_start();
ob_start(); // Start output buffering
include "functions.php";
include "header.php";
include "connection.php";

$user_data = check_login($conn);

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM product WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM product ORDER BY name";
}
$result = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_confirm']) && $_POST['add_confirm'] === 'true') {
    $name = $_POST['name'];
    $des = $_POST['des'];
    $unit = $_POST['unit'];
    $cost_price = $_POST['cost_price'];
    $sale_price = $_POST['sale_price'];
    $critlvl = $_POST['critlvl'];

    if ($unit >= 0 && $cost_price >= 0 && $sale_price >= 0) {
        $insertsql = "INSERT INTO product (name, des, unit, cost_price, sale_price, critlvl) VALUES ('$name', '$des', '$unit', '$cost_price', '$sale_price', '$critlvl')";
        if ($conn->query($insertsql) === TRUE) {
            $_SESSION['add_message'] = "Product added successfully.";
            // Insert into purchase table
            $purchase_sql = "INSERT INTO purchase (name, des, unit, cost_price, sale_price) VALUES ('$name', '$des', '$unit', '$cost_price', '$sale_price')";
            $conn->query($purchase_sql);
        } else {
            $_SESSION['add_message'] = "Error: ". $conn->error;
        }
    } else {
        $_SESSION['add_message'] = "Please enter non-negative numbers for Unit, Cost Price, and Sale Price.";
    }
    header('Location: index.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_confirm']) && $_POST['update_confirm'] === 'true') {
    $update_id = $_POST['update_id'];
    $name = $_POST['update_name'];
    $des = $_POST['update_des'];
    $unit = $_POST['update_unit'];
    $cost_price = $_POST['update_cost_price'];
    $sale_price = $_POST['update_sale_price'];
    $critlvl = $_POST['update_critlvl'];

    $update_query = mysqli_query($conn, "UPDATE `product` SET name='$name', des='$des', unit='$unit', cost_price='$cost_price', sale_price='$sale_price', critlvl='$critlvl' WHERE id = '$update_id'");
    if ($update_query) {
        $_SESSION['update_message'] = "updated successfully.";
    } else {
        $_SESSION['update_message'] = "Failed to update item.";
    }
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_confirm']) && $_POST['delete_confirm'] === 'true') {
    $remove_id = $_POST['delete_id'];
    mysqli_query($conn, "DELETE FROM `product` WHERE id = '$remove_id'");
    $_SESSION['delete_message'] = " deleted successfully.";
    header('Location: index.php');
    exit();
}

if (isset($_SESSION['notification'])) {
    echo '<div class="notification">' . $_SESSION['notification'] . '</div>';
    unset($_SESSION['notification']); // Unset after displaying
}

if (isset($_SESSION['add_message'])) {
    $_SESSION['notification'] = array(
        'message' => 'Product has been added successfully.',
        'type' => 'success'
    );
    unset($_SESSION['add_message']);
}

if (isset($_SESSION['update_message'])) {
    $_SESSION['notification'] = array(
        'message' => 'Product has been updated successfully.',
        'type' => 'success'
    );
    unset($_SESSION['update_message']);
}

if (isset($_SESSION['delete_message'])) {
    $_SESSION['notification'] = array(
        'message' => 'Product has been deleted successfully.',
        'type' => 'success'
    );
    unset($_SESSION['delete_message']);
}

ob_end_flush(); // Flush the output buffer and turn off output buffering
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Stock Status</title>
    <style>
.notification {
    position: fixed;
    top: 10%;
    left: 50%;
    transform: translate(-50%, -10%);
    background-color: #d4edda;
    color: #155724;
    padding: 20px 40px;
    z-index: 9999;
    opacity: 1;
    transition: opacity 0.5s ease-in-out;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    font-size: 1.5rem;
    text-align: center;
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


        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0%;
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

        /* Search Bar Styles */
        .search-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .search-container input[type="text"] {
            width: 300px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
        }

        .search-container button {
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 0;
            cursor: pointer;
            border-radius: 4px;
        }

        .search-container button:hover {
            background-color: #0056b3;
        }

        .search-container input[type="text"]:focus {
            outline: none;
            border-color: #007bff;
        }

        .critical-row {
            background-color: #ffdddd;
        }
    </style>
</head>

<body>
<div id="notification" class="notification"style=display:none;"></div>
<script>
    function showNotification(message, type) {
        var notification = document.getElementById('notification');
        notification.textContent = message;
        notification.className = 'notification ' + type;
        notification.style.display = 'block';

        // Hide the notification after 6 seconds
        setTimeout(function() {
            notification.style.display = 'none';
        }, 5000);
    }

    <?php if(isset($_SESSION['notification'])): ?>
        showNotification('<?php echo $_SESSION['notification']['message']; ?>', '<?php echo $_SESSION['notification']['type']; ?>');
        <?php unset($_SESSION['notification']); ?>
    <?php endif; ?>
</script>
    <?php if(isset($_SESSION['notification'])): ?>
        showNotification('<?php echo $_SESSION['notification']['message']; ?>', '<?php echo $_SESSION['notification']['type']; ?>');
        <?php unset($_SESSION['notification']); ?>
    <?php endif; ?>
</script>
<div class="product-container">
    <div class="container">
        <h2>Stock Status</h2>
        <div class="search-container">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
                <input type="text" name="search" placeholder="Search by product name">
                <button type="submit">Search</button>
            </form>
        </div>
        <?php
        if (isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
            unset($_SESSION['error_message']);
        }
        ?>
        <button id="addProductBtn" class="btn btn-success" style="margin-top: 10px;">Add Product</button>
        <table class="table table-striped" style="width: 100%;">
            <thead>
            <tr>
                <th scope="col">Product Name</th>
                <th scope="col">Variants</th>
                <th scope="col">In Stock</th>
                <th scope="col">Cost Price</th>
                <th scope="col">Selling Price</th>
                <th scope="col">Critical Level</th>
                <th scope="col" style="width: 13%;">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr<?php echo ($row['unit'] <= $row['critlvl']) ? ' class="critical-row"' : ''; ?>>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['des']; ?></td>
                    <td><?php echo $row['unit']; ?></td>
                    <td><?php echo $row['cost_price']; ?></td>
                    <td><?php echo $row['sale_price']; ?></td>
                    <td><?php echo $row['critlvl']; ?></td>
                    <td>
                        <button class="btn btn-primary edit-btn" data-id="<?php echo $row['id']; ?>" data-name="<?php echo $row['name']; ?>" data-des="<?php echo $row['des']; ?>" data-unit="<?php echo $row['unit']; ?>" data-cost_price="<?php echo $row['cost_price']; ?>" data-sale_price="<?php echo $row['sale_price']; ?>" data-critlvl="<?php echo $row['critlvl']; ?>">Edit</button>
                        <button class="btn btn-danger delete-btn" data-id="<?php echo $row['id']; ?>">Delete</button>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                <input type="hidden" name="update_confirm" value="true">
                <input type="hidden" name="update_id" id="update_id">
                <div class="form-group">
                    <label for="update_name">Product Name:</label>
                    <input type="text" name="update_name" id="update_name" required>
                </div>
                <div class="form-group">
                    <label for="update_des">Variants:</label>
                    <select name="update_des" id="update_des" required>
                        <?php
                        $variants_result = $conn->query("SELECT * FROM variants");
                        while ($variant = $variants_result->fetch_assoc()) {
                            echo "<option value='". $variant['name']. "'>". $variant['name']. "</option>";
                        }
                    ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="update_unit">In Stock:</label>
                    <input type="number" name="update_unit" id="update_unit" required>
                </div>
                <div class="form-group">
                    <label for="update_cost_price">Cost Price:</label>
                    <input type="text" name="update_cost_price" id="update_cost_price" required pattern="[0-9]+(\.[0-9]+)?">
                </div>
                <div class="form-group">
                    <label for="update_sale_price">Selling Price:</label>
                    <input type="text" name="update_sale_price" id="update_sale_price" required pattern="[0-9]+(\.[0-9]+)?">
                </div>
                <div class="form-group">
                    <label for="update_critlvl">Critical Level:</label>
                    <input type="number" name="update_critlvl" id="update_critlvl" required>
                </div>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </form>
        </div>
    </div>
</div>
 <!-- Add Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                <input type="hidden" name="add_confirm" value="true">
                <div class="form-group">
                    <label for="name">Product Name:</label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div class="form-group">
                    <label for="des">Variants:</label>
                    <select name="des" id="des" required>
                        <?php
                        $variants_result = $conn->query("SELECT * FROM variants");
                        while ($variant = $variants_result->fetch_assoc()) {
                            echo "<option value='". $variant['name']. "'>". $variant['name']. "</option>";
                        }
                    ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="unit">Quantity:</label>
                    <input type="number" name="unit" id="unit" required>
                </div>
                <div class="form-group">
                    <label for="cost_price">Cost Price:</label>
                    <input type="text" name="cost_price" id="cost_price" required pattern="[0-9]+(\.[0-9]+)?">
                </div>
                <div class="form-group">
                    <label for="sale_price">Selling Price:</label>
                    <input type="text" name="sale_price" id="sale_price" required pattern="[0-9]+(\.[0-9]+)?">
                </div>
                <div class="form-group">
                    <label for="critlvl">Critical Level:</label>
                    <input type="number" name="critlvl" id="critlvl" required>
                </div>
                <button type="submit" class="btn btn-success">Add Product</button>
            </form>
        </div>
    </div>
<script>
    // Edit modal
    var editModal = document.getElementById('editModal');
    var addModal = document.getElementById('addModal');
    var editBtns = document.getElementsByClassName('edit-btn');
    var deleteBtns = document.getElementsByClassName('delete-btn');
    var closeBtns = document.getElementsByClassName('close');
    var addProductBtn = document.getElementById('addProductBtn');

    // Show edit modal
    Array.from(editBtns).forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            var name = this.getAttribute('data-name');
            var des = this.getAttribute('data-des');
            var unit = this.getAttribute('data-unit');
            var costPrice = this.getAttribute('data-cost_price');
            var salePrice = this.getAttribute('data-sale_price');
            var critlvl = this.getAttribute('data-critlvl');

            document.getElementById('update_id').value = id;
            document.getElementById('update_name').value = name;
            document.getElementById('update_des').value = des;
            document.getElementById('update_unit').value = unit;
            document.getElementById('update_cost_price').value = costPrice;
            document.getElementById('update_sale_price').value = salePrice;
            document.getElementById('update_critlvl').value = critlvl;

            editModal.style.display = 'flex';
        });
    });

    // Show add modal
    addProductBtn.addEventListener('click', function() {
        addModal.style.display = 'flex';
    });

    // Close modals
    Array.from(closeBtns).forEach(function(btn) {
        btn.addEventListener('click', function() {
            editModal.style.display = 'none';
            addModal.style.display = 'none';
        });
    });

    // Close modals when clicking outside of the modal content
    window.onclick = function(event) {
        if (event.target == editModal) {
            editModal.style.display = 'none';
        } else if (event.target == addModal) {
            addModal.style.display = 'none';
        }
    }

    // Delete confirmation
    Array.from(deleteBtns).forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = this.getAttribute('data-id');
            if (confirm('Are you sure you want to delete this item?')) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?php echo $_SERVER['PHP_SELF']; ?>';

                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_confirm';
                input.value = 'true';
                form.appendChild(input);

                var idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'delete_id';
                idInput.value = id;
                form.appendChild(idInput);

                document.body.appendChild(form);
                form.submit();
            }
        });
    });
</script>
</body>
</html>
