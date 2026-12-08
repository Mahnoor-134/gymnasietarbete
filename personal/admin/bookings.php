<?php
session_start();
require_once '../../assets/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header('Location: ../../login.php');
    exit();
}

global $taxi;

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_booking'])) {
    $booking_id = (int)$_POST['booking_id'];
   $status      = $_POST['status'];
    $employee_id = !empty($_POST['employee_id']) ? (int)$_POST['employee_id'] : null;

    $sql = "UPDATE resor SET status = :status,employee_id = :employee_id WHERE id = :id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':employee_id', $employee_id, $employee_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $stmt->bindParam(':id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();

   header ('location:' . $_SERVER['PHP_SELF'] . '?updated=1');
    exit();
}

$bookings =  getBookings();
$employees =$taxi->query("SELECT id, name FROM employee ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    
    <nav class="nav">
        <ul class="nav-left">
            <li><a href="add_employee.php">Add Employee</a></li>
            <li><a href="employee.php">Employees</a></li>
            <li><a href="car_admin.php">Add Cars</a></li>
            <li><a href="car_admin.php">Cars</a></li>
            <li><a href="customer.php">Customers</a></li>
        </ul>

        <ul class="nav-right">
            <li><a href="index_admin.php">Home</a></li>
            <li><a href="../../logout.php">Log out</a></li>
            
        </ul>
    </nav>
    
    <h1>Bookings</h1>
    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer Name</th>
                <th>Car Model</th>
                <th>Date & time</th>
                <th>Driver</th>
                <th>Total Price</th>
                <th>status & Actions</th>
            </tr>  
        </thead>
        <tbody>
            
            <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="7">No bookings found.</td>
                </tr>
            <?php else: ?>

            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?php echo (int)$booking['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['car_model']); ?></td>
                    <td><?php echo htmlspecialchars($booking['date_time']); ?></td>
                    <td><?php echo htmlspecialchars($booking['driver_name'] ?? 'Self-drive'); ?></td>
                    <td><?php echo htmlspecialchars($booking['total_price'] ?? '0'); ?>SEK</td>
                    <td>
                        <form method="post" action="">
                            <input type="hidden" name="booking_id" value="<?php echo (int)$booking['booking_id']; ?>">
                           
                            <select name="status">
                                <option value="Pending" <?php if ($booking['status'] === 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="Confirmed" <?php if ($booking['status'] === 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                                <option value="Completed" <?php if ($booking['status'] === 'Completed') echo 'selected'; ?>>Completed</option>
                                <option value="Cancelled" <?php if ($booking['status'] === 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>

                            <select name="employee_id">
                                <option value="">Self Driver (no driver)</option>
                                <?php foreach ($employees as $employee): ?>
                                    <option value="<?php echo (int)$employee['id']; ?>" <?php if ($booking['employee_id'] == $employee['id']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($employee['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit" name="update_booking">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>