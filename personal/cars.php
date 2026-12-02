<?php
session_start();
require_once '../assets/functions.php';


if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['Admin', 'Employee'])) {
    header('Location: ../login.php');
    exit();
}

$cars = getCars();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars</title>
</head>
<body>

    <nav class="nav">
        <ul>
            <?php if ($_SESSION['role'] === 'Admin'): ?>
                <li><a href="admin/index_admin.php">Admin Dashboard</a></li>
                <li><a href="admin/car_admin.php">Manage Cars</a></li>
            <?php else: ?>
                <li><a href="employee/index_employee.php">Employee Dashboard</a></li>
            <?php endif; ?>
            <li><a href="../logout.php">Logga ut</a></li>
        </ul>
    </nav>

    <h1> Available Cars</h1>

    <table>
        <thead>
            <tr>
               <th>Car ID</th>
            <th>Car Model</th>
            <th>Car Brand</th>
            <th>Car Year</th>
            <th>Car Color</th>
            <th>Meter Reading</th>
            <th>Number of rental days</th>
            <th>Price per day</th>
            <th>Included km per day</th>
            <th>Extra km price</th>
            <th>Base cost (Days × Price)</th>
            </tr>
        </thead>
        <tbody>
            <?php
        while ($row = $cars->fetch(PDO::FETCH_ASSOC)) {
            $base_cost = calculate_total_price(
                $row['number_of_rental_days'],
                $row['price_per_day'],
                $row['included_km_per_day'],
                $row['extra_km_price'],
                0
            );

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['car_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['car_model']) . "</td>";
            echo "<td>" . htmlspecialchars($row['car_brand']) . "</td>";
            echo "<td>" . htmlspecialchars($row['car_year']) . "</td>";
            echo "<td>" . htmlspecialchars($row['car_color']) . "</td>";
            echo "<td>" . htmlspecialchars($row['meter_reading']) . "</td>";
            echo "<td>" . htmlspecialchars($row['number_of_rental_days']) . "</td>";
            echo "<td>" . htmlspecialchars($row['price_per_day']) . "</td>";
            echo "<td>" . htmlspecialchars($row['included_km_per_day']) . "</td>";
            echo "<td>" . htmlspecialchars($row['extra_km_price']) . "</td>";
            echo "<td>" . number_format($base_cost, 2) . " SEK</td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>

    <a href="add_car.php">Add New Car</a>
    
</body>
</html>
