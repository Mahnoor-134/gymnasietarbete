<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header('Location: ../../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>Admin</title>
</head>

<body>

    <nav class="nav">
        <ul class="nav-left">
            <li><a href="add_employee.php">Add Employee</a></li>
            <li><a href="employee.php">Employees</a></li>
            <li><a href="car_admin.php">Add Cars</a></li>
            <li><a href="../cars.php">Cars</a></li>
            <li><a href="customer.php">Customers</a></li>
            <li><a href="bookings.php">Bookings</a></li>
        </ul>

        <ul class="nav-right">
            <li><a href="../../logout.php">Log out</a></li>
        </ul>
    </nav>

   <section class="hero2">
    <div class="hero-content2">
        <h1>Welcome, Admin!</h1>
        <p>Manage employees, cars, customers and bookings.</p>
        <a href="car_admin.php" class="hero-btn2">Manage Cars</a>
    </div>
</section>

</body>

</html>