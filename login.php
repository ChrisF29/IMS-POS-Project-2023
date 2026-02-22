<?php 
session_start();

include("connection.php");

$invalid_message = ""; // Initialize the invalid message variable

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Something was posted
    $user_name = $_POST['user_name'];
    $password = $_POST['password'];

    if (!empty($user_name) &&!empty($password) &&!is_numeric($user_name)) {
        // Read from the database
        $query = "SELECT * FROM users WHERE user_name = '$user_name' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result) {
            if ($result && mysqli_num_rows($result) > 0) {
                $user_data = mysqli_fetch_assoc($result);
                
                if ($user_data['password'] === $password) {
                    $_SESSION['user_id'] = $user_data['user_id'];
                    header("Location: index.php");
                    exit();
                }
            }
        }
        
        $invalid_message = "Wrong username or password!";
    } else {
        $invalid_message = "Wrong username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        /* Bordered form */
        body {
            min-height: 80vh;
            background-image: url('https://i.pinimg.com/originals/a2/7e/04/a27e04635714a4c8333c11918d6e76c8.jpg'); /* Specify the path to your background image */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50;
            margin: 50;
            font-family: Arial, sans-serif; /* Use a clean and widely supported font */
            color: #333; /* Set default text color */
        }

        body::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9); /* Adjust opacity here */
            z-index: -1; /* Place the overlay behind other content */
        }

       .container {
            width:500px; /* Adjust width as needed */
            opacity: 0; /* Initial opacity */
            animation: fadeIn 0.5s ease forwards; /* Fade in animation */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        form {
            border: 3px solid #f1f1f1;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8); /* Adjust opacity here (0.8 means 80% opacity) */
            border-radius: 10px;
        }

        input[type=text],
        input[type=password] {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

       .btn-primary {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            font-size: 18px;
            color: white;
            background-color: #fb6262;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

       .btn-primary:hover {
            background-color: #f97c7c;
        }

       .invalid-message {
            color: #ff5733;
            font-size: 16px;
            margin-top: 10px;
        }

        /* Center the avatar image inside this container */
       .imgcontainer {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Add padding to containers */
       .container {
            padding: 20px;
            margin: 0 auto; /* Centers the container horizontally */
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1); /* Add subtle shadow */
        }

       .card {
            margin-top: 20px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8); /* Adjust opacity here (0.8 means 80% opacity) */
            border-radius: 10px;
            border: 1px solid#f1f1f1;
        }

      .card-header {
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: bold; /* Make the header bold */
        }

      .form-group {
            margin-bottom: 15px;
        }

        /* Custom style for labels */
       label {
            color: #333;
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }
    </style>
</head>
<div class="container">
    <div class="card">
        <div class="card-header">
            Sign In
        </div>
        <form id="loginForm" method="post">
            <div class="imgcontainer">
                <img src="https://i.pinimg.com/originals/34/92/76/3492765dd4616299f445c84a7f490484.png" alt="Logo" class="logo" style="width: 250px;">
            </div>
            <div class="form-group">
                <label for="user_name">Username</label>
                <input type="text" class="form-control" placeholder="Enter Username" name="user_name" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" placeholder="Enter Password" name="password" id="password" required>
                <input type="checkbox" onclick="showPassword()"> Show Password
            </div>
            <div class="form-group">
                <input type="submit" value="Login" class="btn btn-primary" name="submit">
            </div>
            <?php if ($invalid_message!= "" && isset($_POST['submit'])):?>
                <div class="invalid-message">
                    <?php echo $invalid_message;?>
                </div>
            <?php endif;?>
        </form>
    </div>
</div>

<script>
    function showPassword() {
        var x = document.getElementById("password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }

    // Fade in the container after a delay
    setTimeout(() => {
        document.querySelector('.container').style.opacity = '1';
    }, 500);
</script>

</body>
</html>