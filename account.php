<?php
session_start();
ob_start(); // Start output buffering
include "functions.php";
include "header.php";
include "connection.php";

$user_data = check_login($conn);

$update_successful = false;
$update_error = false;

$sql = "SELECT * FROM users ORDER BY user_name";

$result = $conn->query($sql);

if(isset($_POST['update_btn'])) {
    $update_id = $_POST['update_id'];
    $user_name = $_POST['update_user_name'];
    $password = $_POST['update_password'];

    // Loop through the arrays of values and update each row individually
    foreach ($update_id as $index => $id) {
        $user_name_value = $user_name[$index];
        $password_value = $password[$index];

        if (strlen($password_value) < 8) {
            $update_error = true;
            break; // Exit the loop if any password is less than 8 characters
        }

        $update_query = mysqli_query($conn, "UPDATE `users` SET password = '$password_value', user_name='$user_name_value' WHERE id = '$id'");

        if ($update_query) {
            $update_successful = true;
        } else {
            $update_successful = false;
            break; // Exit the loop if any update fails
        }
    }
}

ob_end_flush(); // Flush the output buffer and turn off output buffering
?>

<html>
<head>
    <title>Account Information</title>
</head>
<body>
    <div class="container">
        <h2>Account Information</h2>
        <form method="post" action="" id="update_form">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">User ID</th>
                        <th scope="col">User Name</th>
                        <th scope="col">Password</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        // output data of each row
                        while($row = mysqli_fetch_assoc($result)) {
                            $uniqueId = uniqid(); // Generate a unique ID for each row
                    ?>
                    <tr>
                        <td><?php echo $row['user_id']; ?></td>
                        <input type="hidden" name="update_id[]" value="<?php echo $row['id'];?>">
                        <td><input type="text" name="update_user_name[]" value="<?php echo $row['user_name'];?>"></td>
                        <td>
                            <input type="password" name="update_password[]" id="password_<?php echo $uniqueId;?>" value="<?php echo $row['password'];?>">
                            <input type="checkbox" id="show_password_<?php echo $uniqueId;?>" class="show-password" data-password-id="<?php echo $uniqueId;?>">
                            <label for="show_password_<?php echo $uniqueId;?>">Show password</label>
                        </td>
                        <td><button type="submit" class="btn btn-success" name="update_btn">Update</button></td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo "0 results";
                    }
                    ?>
                </tbody>
            </table>
        </form>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var checkboxes = document.querySelectorAll('.show-password');
            for (var i = 0; i < checkboxes.length; i++) {
                var checkbox = checkboxes[i];
                checkbox.addEventListener('change', function() {
                    var passwordId = this.getAttribute('data-password-id');
                    var passwordInput = document.getElementById('password_' + passwordId);
                    if (this.checked) {
                        passwordInput.type = 'text';
                    } else {
                        passwordInput.type = 'password';
                    }
                });
            }
        });

        document.getElementById('update_form').addEventListener('submit', function(event) {
            var passwords = document.querySelectorAll('input[name="update_password[]"]');
            for (var i = 0; i < passwords.length; i++) {
                if (passwords[i].value.length < 8) {
                    alert("Password must be at least 8 characters long.");
                    event.preventDefault();
                    return false;
                }
            }
        });

        document.addEventListener("DOMContentLoaded", function() {
            var updateSuccessful = <?php echo $update_successful ? 'true' : 'false'; ?>;
            var updateError = <?php echo $update_error ? 'true' : 'false'; ?>;
            if (updateSuccessful) {
                alert("Account updated successfully");
                // Redirect to prevent resubmission on refresh
                window.location.href = window.location.href.split('?')[0]; // Redirect to the same page
            }
            if (updateError) {
                alert("Update failed: Password must be at least 8 characters long.");
            }
        });
    </script>
</body>
</html>
