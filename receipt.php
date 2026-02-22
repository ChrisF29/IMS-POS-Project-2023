<?php
ob_start(); // Start output buffering
session_start(); // Start the session

// Check if transaction details are set in the session
if (!isset($_SESSION['transaction_details'])) {
    // Redirect to sales.php if no transaction details are found
    header('Location: sales.php');
    exit();
}

$transaction_details = $_SESSION['transaction_details'];
$payment = $_SESSION['payment'];
$totalprice = $_SESSION['totalprice'];
$change = $_SESSION['change'];

// Clear the transaction details from the session
unset($_SESSION['transaction_details']);
unset($_SESSION['payment']);
unset($_SESSION['totalprice']);
unset($_SESSION['change']);

ob_end_flush(); // Flush the output buffer and turn off output buffering
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Receipt</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .receipt-container {
            margin-top: 50px;
        }
        .receipt-table {
            width: 100%;
        }
        .receipt-heading {
            text-align: center;
            margin-bottom: 20px;
        }
        .total-row {
            font-weight: bold;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            .print-container, .print-container * {
                visibility: visible;
            }
            .print-container {
                position: absolute;
                left: 0;
                top: 0;
            }
            .print-container .receipt-heading {
                text-align: center;
                margin-bottom: 20px;
            }
            .print-container .receipt-table {
                width: 100%;
            }
            .print-container .total-row {
                font-weight: bold;
            }
            .text-center {
                text-align: center !important; /* Override Bootstrap text-align */
            }
        }
    </style>
</head>
<body>
<?php include "header.php"; ?>
<div class="container receipt-container">
    <div class="print-container">
        <h2 class="receipt-heading">Transaction Receipt</h2>
        <table class="table table-striped receipt-table">
            <thead>
            <tr>
                <th scope="col">Product Name</th>
                <th scope="col">Variant</th> <!-- Add this header -->
                <th scope="col">Quantity</th>
                <th scope="col">Unit Price</th>
                <th scope="col">Total Price</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($transaction_details as $item): ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo $item['des']; ?></td> <!-- Display variant description -->
                    <td><?php echo $item['unitsale']; ?></td>
                    <td><?php echo $item['unitprice']; ?></td>
                    <td><?php echo $item['totalprice_item']; ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4">Total</td>
                <td><?php echo $totalprice; ?></td>
            </tr>
            <tr>
                <td colspan="4">Payment</td>
                <td><?php echo $payment; ?></td>
            </tr>
            <tr>
                <td colspan="4">Change</td>
                <td><?php echo $change; ?></td>
            </tr>
            </tbody>
        </table>
        <div class="text-center mt-3">
            <a href="sales.php" class="btn btn-primary">Back to Sales</a>
            <button class="btn btn-secondary ml-2" onclick="window.print()">Print Receipt</button>
        </div>
    </div>
</div>
</body>
</html>
