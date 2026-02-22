<?php
include 'header.php';
include 'connection.php';

$t = 0;
$starttime = '';
$endtime = '';

if (isset($_POST['submit'])) {
    $starttime = $_POST['starttime'];
    $endtime = $_POST['endtime'];

    $sql = "SELECT s.*, p.cost_price FROM sales s
        JOIN product p ON s.productid = p.id
        WHERE s.created_at >= '$starttime' AND s.created_at < '$endtime'
        ORDER BY s.created_at DESC"; // You can change DESC to ASC for ascending order
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Added Stock Report</title>
    <style>
        body {
            padding-top: 56px;
            margin-top: 20px;
        }

        /* Adjusted button styles */
        .generate-report-button,
        .print-button {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        /* Hide buttons when printing */
        @media print {
            .generate-report-button,
            .print-button {
                display: none !important;
            }
        }

        /* Style for vertical line */
        .vertical-line {
            border-right: 1px solid #000;
            height: 200px; /* Adjust height according to your design */
            margin-right: 10px; /* Adjust margin as needed */
        }

        .flex-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .flex-container > div {
            flex: 1;
            min-width: 200px;
        }

        .button-container {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="mb-4">
            <div class="flex-container">
                <div>
                    <label for="starttime" class="form-label">Start (date and time):</label>
                    <input type="datetime-local" id="starttime" name="starttime" class="form-control" value="<?php echo htmlspecialchars($starttime); ?>">
                </div>
                <div>
                    <label for="endtime" class="form-label">End (date and time):</label>
                    <input type="datetime-local" id="endtime" name="endtime" class="form-control" value="<?php echo htmlspecialchars($endtime); ?>">
                </div>
            </div>
            <div class="button-container">
                <button type="submit" name="submit" class="btn btn-primary generate-report-button">Generate Sales-Report</button>
                <button type="button" onclick="window.print();" class="btn btn-secondary print-button">Print Sales-Report</button>
            </div>
        </form>

        <div class="container pendingbody">
            <h2>Sales Report</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Variant</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Price</th>
                        <th scope="col">Total</th>
                        <th scope="col">Profit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_profit = 0; // Initialize total profit variable

                    if (isset($_POST['submit'])) {
                        $t = 0;

                        if ($result && mysqli_num_rows($result) > 0) {
                            // Output data of each row
                            while ($row = mysqli_fetch_assoc($result)) {
                                $profit = $row["totalprice"] - ($row["sellunit"] * $row["cost_price"]);
                                $total_profit += $profit; // Add profit to total profit
                                $t += $row["totalprice"];
                    ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["description"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["sellunit"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["cost_price"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["totalprice"]); ?></td>
                                    <td><?php echo htmlspecialchars($profit); ?></td>
                                </tr>
                    <?php
                            }
                        } else {
                            echo "<tr><td colspan='5'>No results found</td></tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
            <div class="alert alert-info" role="alert">
                Total Sales: <?php echo htmlspecialchars($t); ?> Peso <br>
                Total Profit: <?php echo htmlspecialchars($total_profit); ?> Peso
            </div>
        </div>
    </div>
</body>
</html>
