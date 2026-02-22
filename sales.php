<?php
session_start(); // Start the session

include "connection.php";
include "functions.php";
$user_data = check_login($conn);

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM product WHERE name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM product ORDER BY name";
}
$result = mysqli_query($conn, $sql);

// Check if a notification message is stored in the session
if (isset($_SESSION['notification'])) {
    $message = $_SESSION['notification'];
    unset($_SESSION['notification']);
} else {
    $message = "";
}

if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $unit = $_POST['unit'];
    $unitprice = $_POST['unitprice'];
    $unitsale = $_POST['unitsale'];
    $des = $_POST['des']; // Get the variant from the form

    // Check if the item is already in the cart
    $item_found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['unitsale'] += $unitsale;
            $item_found = true;
            break;
        }
    }
    if (!$item_found) {
        // Add product to the cart
        $_SESSION['cart'][] = [
            'id' => $id,
            'name' => $name,
            'des' => $des, // Store the variant in the cart array
            'unit' => $unit,
            'unitprice' => $unitprice,
            'unitsale' => $unitsale
        ];
    }
    // Reduce stock in real-time
    $new_unit = $unit - $unitsale;
    $updatesql = "UPDATE product SET unit = '$new_unit' WHERE id = '$id'";
    mysqli_query($conn, $updatesql);

    $_SESSION['notification'] = "Item added to cart";
    header('Location:sales.php');
    exit();
}

if (isset($_POST['remove_from_cart'])) {
    $index = $_POST['index'];
    $unitsale = $_SESSION['cart'][$index]['unitsale'];
    $product_id = $_SESSION['cart'][$index]['id'];

    // Increase stock back when removing from the cart
    $product_sql = "SELECT unit FROM product WHERE id = '$product_id'";
    $product_result = mysqli_query($conn, $product_sql);
    $product = mysqli_fetch_assoc($product_result);
    $new_unit = $product['unit'] + $unitsale;

    $updatesql = "UPDATE product SET unit = '$new_unit' WHERE id = '$product_id'";
    mysqli_query($conn, $updatesql);

    unset($_SESSION['cart'][$index]);
    $_SESSION['notification'] = "Item removed from cart";
    header('Location:sales.php');
    exit();
}

if (isset($_POST['submit_cart'])) {
    $payment = $_POST['payment'];
    $totalprice = 0;

    foreach ($_SESSION['cart'] as $item) {
        $totalprice += $item['unitprice'] * $item['unitsale'];
    }

    $change = $payment - $totalprice;

    if ($change < 0) {
        $message = "Not enough payment.";
    } else {
        mysqli_begin_transaction($conn);

        $success = true;
        $transaction_details = []; // Array to store transaction details
        foreach ($_SESSION['cart'] as $item) {
            $u_unit = $item['unit'] - $item['unitsale'];
            $totalprice_item = $item['unitprice'] * $item['unitsale'];

            $insertsql = "INSERT INTO sales(name, productid, description, sellunit, sale_price, totalprice, payment, `change`) 
             VALUES ('{$item['name']}', '{$item['id']}', '{$item['des']}', '{$item['unitsale']}', '{$item['unitprice']}', '$totalprice_item', '$payment', '$change')";
            $updatesql = "UPDATE product SET unit = '$u_unit' WHERE id = '{$item['id']}'";

            if (!mysqli_query($conn, $insertsql) || !mysqli_query($conn, $updatesql)) {
                $success = false;
                break;
            } else {
                $transaction_details[] = [
                    'name' => $item['name'],
                    'unitsale' => $item['unitsale'],
                    'unitprice' => $item['unitprice'],
                    'totalprice_item' => $totalprice_item,
                    'des' => $item['des']  // Include variant description
                ];
            }
        }

        if ($success) {
            mysqli_commit($conn);
            $_SESSION['transaction_details'] = $transaction_details; // Store transaction details in session
            $_SESSION['payment'] = $payment;
            $_SESSION['totalprice'] = $totalprice;
            $_SESSION['change'] = $change;
            $_SESSION['notification'] = "Sale recorded successfully";
            unset($_SESSION['cart']); // Clear the cart
            header('Location:receipt.php'); // Redirect to receipt page
            exit();
        } else {
            mysqli_rollback($conn);
            $message = "Error recording sale: " . mysqli_error($conn);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sales</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"> <!-- Add Font Awesome CSS -->
    <style>
        .notification {
            position: fixed;
            top: 20%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #d4edda;
            color: #155724;
            padding: 20px 40px;
            border-radius: 10px;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            font-size: 1.5rem;
            text-align: center;
        }
        
        .notification.show {
            opacity: 1;
        }

        .critical-row {
            background-color: #f8d7da;
        }

        .sales-heading {
            text-align: left;
        }

        .main-container {
            display: flex;
            justify-content: center;
        }

        .table {
            margin: 0 auto;
        }

        .cart-table {
            margin-top: 20px;
        }

        .payment-input, #change {
            width: calc(100% - 10px); /* Adjust width to accommodate label */
            display: inline-block; /* Ensure input fields are on the same line as labels */
        }

        .form-group label {
            text-align: left;
            display: block; /* Ensure label takes up full width */
        }

        .form-inline {
            display: flex;
            justify-content: flex-start; /* Align to the left */
        }

        .form-control {
            margin: 5px;
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .btn-primary, .btn-success, .btn-danger {
            margin: 5px;
            display: inline-block;
            font-weight: 400;
            color: #fff;
            text-align: center;
            vertical-align: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            background-color: #007bff;
            border: 1px solid transparent;
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            border-radius: .25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .btn-cart {
            font-size: 1.25rem; /* Increase icon size */
            color: #fff;
            background-color: #28a745; /* Green background */
            border: none;
            padding: .375rem .75rem;
            border-radius: .25rem;
            transition: background-color .15s ease-in-out;
        }

        .btn-cart:hover {
            background-color: #218838; /* Darker green on hover */
        }

        .total-row {
            font-weight: bold;
        }

        .search-container {
            margin-bottom: 20px;
            text-align: left;
        }

        .products-container {
            margin-right: 20px; /* Adjust the margin as needed */
        }

        .cart-container {
            margin-left: 20px; /* Adjust the margin as needed */
        }
        .payment-container {
            text-align: left; /* Align the content to the left */
            width: 50%; /* Adjust the width as needed */
            margin-right: 20px; /* Adjust the right margin to maintain distance */
        }
    </style>
</head>
<body>

<?php include "header.php"; ?> <!-- Include the header -->

<div class="container">
    <div class="search-container">
        <h2 class="sales-heading">Point of Sales</h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="form-inline">
            <input type="text" name="search" placeholder="Search by product name" class="form-control">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
    <div class="notification text-center <?php echo !empty($message) ? 'show' : ''; ?>">
        <div id="notification-message" class="notification-message"><?php echo $message; ?></div>
    </div>

    <div class="main-container">
        <div class="products-container col-md-6">
            <h2 class="sales-heading">Products</h2>
            <table class="table table-striped" style="width: 108%;">
                <thead>
                <tr>
                    <th scope="col">Product Name</th>
                    <th scope="col">Variants</th>
                    <th scope="col">In stock</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                            <tr class="<?php echo $row['unit'] < $row['critlvl'] ? 'critical-row' : ''; ?>">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
                                <input type="hidden" name="des" value="<?php echo $row['des']; ?>">
                                <input type="hidden" name="unit" value="<?php echo $row['unit']; ?>">
                                <input type="hidden" name="unitprice" value="<?php echo $row['sale_price']; ?>">
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['des']; ?></td>
                                <td><?php echo $row['unit']; ?></td>
                                <td><?php echo $row['sale_price']; ?></td>
                                <td>
                                    <div class="form-group">
                                        <input type="number" name="unitsale" class="form-control quantity-input"
                                               min="1" max="<?php echo $row['unit']; ?>" required>
                                    </div>
                                </td>
                                <td>
                                    <button type="submit" class="btn-cart" name="add_to_cart">
                                        <i class="fas fa-cart-plus"></i> <!-- Font Awesome Cart Icon -->
                                    </button>
                                </td>
                            </tr>
                        </form>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6'>No results found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
        <div class="cart-container col-md-6">
            <h2 class="sales-heading">Cart</h2>
            <table class="table table-striped cart-table">
                <thead>
                <tr>
                    <th scope="col">Product Name</th>
                    <th scope="col">Variant</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Price</th>
                    <th scope="col">Total Price</th>
                    <th scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $cart_total = 0; // Initialize the $cart_total variable
                foreach ($_SESSION['cart'] as $index => $item) {
                    $totalprice_item = $item['unitprice'] * $item['unitsale'];
                    $cart_total += $totalprice_item;
            ?>
                <tr>
                    <td><?php echo $item['name'];?></td>
                    <td><?php echo $item['des'];?></td>
                    <td><?php echo $item['unitsale'];?></td>
                    <td><?php echo $item['unitprice'];?></td>
                    <td><?php echo $totalprice_item;?></td>
                    <td>
                        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                            <input type="hidden" name="index" value="<?php echo $index;?>">
                            <button type="submit" class="btn btn-danger" name="remove_from_cart">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php
                }
            ?>
                <tr class="total-row">
                    <td colspan="4">Total</td>
                    <td><?php echo $cart_total;?></td>
                    <td></td>
                </tr>
                </tbody>
            </table>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="text-center">
                <div class="form-group">
                    <label for="payment">Payment:</label>
                    <input type="number" step="0.01" name="payment" class="form-control payment-input" required oninput="calculateChange()">
                </div>
                <div class="form-group">
                    <label for="change">Change:</label>
                    <input type="text" id="change" class="form-control" readonly>
                </div>
                <button type="submit" class="btn btn-primary" name="submit_cart">Check</button>
            </form>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        if ($('.notification').hasClass('show')) {
            setTimeout(function() {
                $('.notification').removeClass('show');
            }, 3000); // Hide notification after 3 seconds
        }
    });

    $('.quantity-input').on('input', function() {
        var $row = $(this).closest('tr');
        var unitPrice = parseFloat($row.find('input[name="unitprice"]').val());
        var quantity = parseInt($(this).val());
        var totalPrice = unitPrice * quantity;
        $row.find('.total-price').val(totalPrice.toFixed(2));
    });

    // Function to calculate change
    function calculateChange() {
        var payment = parseFloat($('input[name="payment"]').val());
        var total = <?php echo $cart_total; ?>;
        var change = payment - total;
        $('#change').val(change.toFixed(2));
    }

    // Call calculateChange function when payment input changes
    $('input[name="payment"]').on('input', calculateChange);
</script>
</body>
</html>
