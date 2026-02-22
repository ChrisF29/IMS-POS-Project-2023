<?php
include 'header.php';
include 'connection.php';

$t = 0;
$starttime = '';
$endtime = '';

if (isset($_POST['submit'])) {
    $starttime = $_POST['starttime'];
    $endtime = $_POST['endtime'];

    $sql = "SELECT * FROM purchase
            WHERE created_at >= '$starttime' AND created_at < '$endtime'";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Added-Stock Report</title>
    <style>
        body {
            padding-top: 56px;
            margin-top: 20px;
        }

        .generate-report-button,
        .print-button {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        @media print {
            .generate-report-button,
            .print-button {
                display: none !important;
            }
        }

        .vertical-line {
            border-right: 1px solid #000;
            height: 200px;
            margin-right: 10px;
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
                <button type="submit" name="submit" class="btn btn-primary generate-report-button">Generate Added-Stock Report</button>
                <button type="button" onclick="window.print();" class="btn btn-secondary print-button">Print Added-Stock Report</button>
            </div>
        </form>

        <div class="container pendingbody">
            <h2>Added-Stock Report</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Variant</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Cost Price</th>
                        <th scope="col">Sale Price</th>
                        <th scope="col">Total Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_cost = 0; // Initialize total cost variable

                    if (isset($_POST['submit'])) {
                        $t = 0;

                        if ($result && mysqli_num_rows($result) > 0) {
                            // Output data of each row
                            while ($row = mysqli_fetch_assoc($result)) {
                                $total = $row["unit"] * $row["cost_price"];
                                $total_cost += $total; // Add total to total cost
                    ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["des"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["unit"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["cost_price"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["sale_price"]); ?></td>
                                    <td><?php echo htmlspecialchars($total); ?></td>
                                </tr>
                    <?php
                            }
                        } else {
                            echo "<tr><td colspan='6'>No results found</td></tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
            <div class="alert alert-info" role="alert">
                Total Added-Stock Cost: <?php echo htmlspecialchars($total_cost); ?> Peso
            </div>
        </div>
    </div>
</body>
</html>
