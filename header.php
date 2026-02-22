<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background-color: #EF9090;
            margin-bottom: 5px;
        }

        .navbar-brand {
            font-weight: bold;
            color: #fff;
        }

        .navbar-brand img {
            width: 40px;
            margin-right: 10px;
            vertical-align: middle;
        }

        .navbar-toggler {
            border-color: #fff;
        }

        .navbar-nav {
            width: 90%;
            justify-content: center;
        }

        .nav-item-container {
            text-align: center;
            min-width: 120px;
            padding: 10px 15px;
            border-right: 1px solid #fff;
        }

        .nav-item-container:last-child {
            border-right: none;
        }

        .nav-item-container:hover {
            background-color: #D07979;
            box-shadow: 5px 5px 10px rgba(0,0,0,0.5);
        }

        .nav-link {
            color: #fff !important;
            text-decoration: none;
        }

        body {
            padding-top: 70px;
            margin-top: 20px;
        }

        .dropdown-container .dropdown-toggle {
            width: 100%;
            text-align: center;
            padding: 10px 15px;
            border: none !important;
            background-color: transparent !important;
        }

        .dropdown-menu {
            min-width: 120px;
        }

        .active {
            background-color: #D07979;
            box-shadow: 5px 5px 10px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="https://i.pinimg.com/originals/f3/ce/9b/f3ce9b0a5d2abfe66108cdff5b2be8ed.png" alt="Peaches Logo">
            Sales and Inventory Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="navbar-nav ms-auto">
                <div class="nav-item">
                    <div class="nav-item-container">
                        <a class="nav-link" href="sales.php">POS</a>
                    </div>
                </div>
                <div class="nav-item">
                    <div class="nav-item-container dropdown-container">
                        <div class="dropdown">
                            <button class="nav-link btn dropdown-toggle" type="button" id="stockDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                Stock
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="stockDropdown">
                                <li><a class="dropdown-item" href="index.php">Stock Management</a></li>
                                <li><a class="dropdown-item" href="add_variant.php">Add Variant</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-item">
                    <div class="nav-item-container dropdown-container">
                        <div class="dropdown">
                            <button class="nav-link btn dropdown-toggle" type="button" id="supplierDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                Supplier
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="supplierDropdown">
                                <li><a class="dropdown-item" href="supplier.php">Supplier Management</a></li>
                                <li><a class="dropdown-item" href="purchase_order.php">Purchase Order</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-item">
                    <div class="nav-item-container dropdown-container">
                        <div class="dropdown">
                            <button class="nav-link btn dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                Records
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="inventory_report.php">Inventory Report</a></li>
                                <li><a class="dropdown-item" href="purchase_report.php">Added-Stock Report</a></li>
                                <li><a class="dropdown-item" href="sales_report.php">Sales Report</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="nav-item">
                    <div class="nav-item-container">
                        <a class="nav-link" href="account.php">Account</a>
                    </div>
                </div>
                <div class="nav-item">
                    <div class="nav-item-container">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>
</body>
</html>
