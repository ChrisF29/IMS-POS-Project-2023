<?php
session_start();
ob_start();
include "functions.php";
include "header.php";
include "connection.php";

$user_data = check_login($conn);

if (isset($_SESSION['delete_message'])) {
    echo '<div class="alert alert-success delete-notification fade-in-out">Variant deleted successfully</div>';
    unset($_SESSION['delete_message']);
}

if (isset($_SESSION['update_message'])) {
    echo '<div class="alert alert-success update-notification fade-in-out">Variant updated successfully</div>';
    unset($_SESSION['update_message']);
}

if (isset($_SESSION['add_message'])) {
    echo '<div class="alert alert-success add-notification fade-in-out">Variant added successfully</div>';
    unset($_SESSION['add_message']);
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM variants WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM variants ORDER BY name";

}

$result = $conn->query($sql);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_confirm']) && $_POST['add_confirm'] === 'true') {
        $name = $_POST['name'];

        $insertsql = "INSERT INTO variants (name) VALUES ('$name')";
        if ($conn->query($insertsql) === TRUE) {
            $_SESSION['add_message'] = "Variant added successfully.";
        } else {
            $_SESSION['add_message'] = "Error: " . $conn->error;
        }
        header('Location: add_variant.php');
        exit();
    } elseif (isset($_POST['update_confirm']) && $_POST['update_confirm'] === 'true') {
        $update_id = $_POST['update_id'];
        $name = $_POST['update_name'];

        $update_query = "UPDATE variants SET name='$name' WHERE id = '$update_id'";
        if ($conn->query($update_query) === TRUE) {
            $_SESSION['update_message'] = "Variant updated successfully.";
        } else {
            $_SESSION['update_message'] = "Failed to update variant.";
        }
        header('Location: add_variant.php');
        exit();
    } elseif (isset($_POST['delete_confirm']) && $_POST['delete_confirm'] === 'true') {
        $remove_id = $_POST['delete_id'];
        $conn->query("DELETE FROM variants WHERE id = '$remove_id'");
        $_SESSION['delete_message'] = "Variant deleted successfully.";
        header('Location: add_variant.php');
        exit();
    }
}

ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Variant Management</title>
    <style>
        .alert {
            position: fixed;
            top: 26%;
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
    max-width: 400px;
    max-length: 400px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    animation: slideDown 0.3s ease-out;
    margin: auto;
    position: absolute;
    top: 50%; /* Adjust top position */
    left: 50%;
    transform: translate(-50%, -50%);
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
           border-radius:0;
           margin-right: 5px; 
             padding-right: 10px; 
        }
        th:last-child,
        td:last-child {
            width: 100px; /* Adjust the width as needed */
        }

.editVariantBtn,
.deleteVariantBtn {
    border-radius: 6px !important; /* Ensure the border-radius is applied */
}


    </style>
</head>
<body>
<div class="container">
    <h2>Variant Management</h2>
    <!-- Add Variant Button -->
    <button id="addVariantBtn" class="btn btn-success btn-small" style="margin-bottom: 10px;">Add Variant</button>
    <!-- Variant Table -->

<table class="table table-striped" style="width: 98%;">
        <thead>
        <tr>
            <th scope="col">Variant Name</th>
            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
               ?>
              <tr data-id="<?php echo $row['id'];?>">
    <td><?php echo $row['name'];?></td>
    <td>
    <div class="btn-group" role="group" aria-label="Actions">
        <button class="btn btn-primary btn-small btn-edit editVariantBtn" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['name'];?>">Edit</button>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" class="delete-form" onsubmit="return confirmDelete()">
            <input type="hidden" name="delete_id" value="<?php echo $row['id'];?>">
            <input type="hidden" name="delete_confirm" value="true">
            <button type="submit" class="btn btn-danger btn-small btn-delete deleteVariantBtn">Delete</button>
        </form>
    </div>
</td>


                <?php
            }
        } else {
            echo "<tr><td colspan='2'>No variants found.</td></tr>";
        }
       ?>
        </tbody>
    </table>
</div>
<!-- Add Variant Modal -->
<div id="addVariantModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 class="modal-title">Add Variant</h2>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
            <input type="hidden" name="add_confirm" value="true">
            <div class="form-group">
                <label for="add_name">Variant Name:</label>
                <input type="text" name="name" id="add_name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Add Variant</button>
        </form>
    </div>
</div>

<!-- Update Variant Modal -->
<div id="updateVariantModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 class="modal-title">Update Variant</h2>
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
            <input type="hidden" name="update_confirm" value="true">
            <input type="hidden" name="update_id" id="update_id">
            <div class="form-group">
                <label for="update_name">Variant Name:</label>
                <input type="text" name="update_name" id="update_name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Variant</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addVariantModal = document.getElementById('addVariantModal');
    const updateVariantModal = document.getElementById('updateVariantModal');

    const addVariantBtn = document.getElementById('addVariantBtn');
    const editVariantBtns = document.querySelectorAll('.editVariantBtn');

    const addVariantCloseBtn = addVariantModal.querySelector('.close');
    const updateVariantCloseBtn = updateVariantModal.querySelector('.close');

    addVariantBtn.onclick = function() {
        addVariantModal.style.display = 'block';
    }

    addVariantCloseBtn.onclick = function() {
        addVariantModal.style.display = 'none';
    }

    editVariantBtns.forEach(function(btn) {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');

            document.getElementById('update_id').value = id;
            document.getElementById('update_name').value = name;

            updateVariantModal.style.display = 'block';
        }
    });

    updateVariantCloseBtn.onclick = function() {
        updateVariantModal.style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == addVariantModal) {
            addVariantModal.style.display = 'none';
        }
        if (event.target == updateVariantModal) {
            updateVariantModal.style.display = 'none';
        }
    }
});

function confirmDelete() {
    return confirm('Are you sure you want to delete this variant?');
}
</script>
</body>
</html>