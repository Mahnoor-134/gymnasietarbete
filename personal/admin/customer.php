<?php


session_start();
require_once '../../assets/functions.php';  


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header('Location: ../../login.php');
    exit();
}

global $taxi;


if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_customer'])) {
    $customer_id = (int)$_POST['customer_id'];
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];

    $sql = "UPDATE users SET name = :name, email = :email, phone = :phone WHERE id = :id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
    $stmt->execute();

   header ('location:' . $_SERVER['PHP_SELF'] . '?updated=1');
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_customer'])) {
    $customer_id = (int)$_POST['customer_id'];

    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
    $stmt->execute();

   header ('location:' . $_SERVER['PHP_SELF'] . '?deleted=1');
    exit();
}





$customers = getCustomers();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <nav class="nav">
        <ul class="nav-left">
              <li><a href="add_employee.php">Add Employee</a></li>
            <li><a href="car_admin.php">Add Cars</a></li>
            <li><a href="cars.php">Cars</a></li>
            <li><a href="bookings.php">Bookings</a></li>
        </ul>

        <ul class="nav-right">
           <li><a href="index_admin.php">Home</a></li>    
           <li><a href="../../logout.php">Log out</a></li>
            
        </ul>
    </nav>


    <h1>Customers</h1>

    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Postal Code</th>
                <th>Actions</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="8">No customers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?php echo (int)$customer['id']; ?></td>
                        <td><?php echo htmlspecialchars($customer['name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone'] ?? 'No phone'); ?></td>
                        <td><?php echo htmlspecialchars($customer['address'] ?? 'No address'); ?></td>
                        <td><?php echo htmlspecialchars($customer['postal_code'] ?? 'No postal code'); ?></td>
                        <td>
                            <a href="edit_customer.php?id=<?php echo (int)$customer['id']; ?>">Edit</a>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="customer_id" value="<?php echo (int)$customer['id']; ?>">
                                <button type="submit" name="delete_customer" onclick="return confirm('Are you sure you want to delete this customer?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    

    


</body>

</html>