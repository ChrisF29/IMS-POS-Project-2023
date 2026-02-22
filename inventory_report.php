<?php
include 'header.php';
include 'connection.php';

// Update the query to select from the product table
$result = $conn->query("SELECT name, des, unit, cost_price, sale_price FROM product");

$t_sale = 0; // Total sale price

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Report</title>
    <style>
        body {
            padding-top: 56px;
            margin-top: 20px;
        }
        
        /* Adjusted button styles */
       .print-button {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        /* Hide button when printing */
        @media print {
           .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="container pendingbody">
            <h2>Inventory Report</h2>
            <button onclick="window.print()" class="btn btn-secondary print-button">Print Inventory Report</button>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Product Name</th>
                        <th scope="col">Product Variant</th>
                        <th scope="col">In Stock</th>
                        <th scope="col">Cost Price</th>
                        <th scope="col">Selling Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $totalSalePrice = $row['unit'] * $row['sale_price'];
                            $t_sale += $totalSalePrice;
                   ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']);?></td>
                                <td><?php echo htmlspecialchars($row['des']);?></td>
                                <td><?php echo htmlspecialchars($row['unit']);?></td>
                                <td><?php echo htmlspecialchars($row['sale_price']);?></td>
                                <td><?php echo htmlspecialchars(number_format($totalSalePrice, 2));?></td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No results found</td></tr>";
                    }
                   ?>
                </tbody>
            </table>
            <div class="alert alert-info" role="alert">
                Total Stock Value: <?php echo htmlspecialchars(number_format($t_sale, 2));?> Peso
            </div>
        </div>
    </div>
</body>
</html>
