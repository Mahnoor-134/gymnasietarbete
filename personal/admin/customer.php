<?php


session_start();
require_once '../../assets/functions.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header('Location: ../../login.php');
    exit();
}

global $taxi;

//update customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_customer'])) {
    $customer_id = (int)$_POST['customer_id'];
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $adress      = $_POST['adress'];
    $postal_adress = $_POST['postal_adress'];

    $sql = "UPDATE users SET name = :name, email = :email, phone = :phone, adress = :adress, postal_adress = :postal_adress WHERE id = :id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':adress', $adress);
    $stmt->bindParam(':postal_adress', $postal_adress);
    $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
    $stmt->execute();

    header('location:' . $_SERVER['PHP_SELF'] . '?updated=1');
    exit();
}

//edit customer
if (isset($_POST['edit_customer'])) {
    $customer_id = (int)$_POST['customer_id'];
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $adress      = $_POST['adress'];
    $postal_adress = $_POST['postal_adress'];


    $customersData = [
        'customer_id'         => filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT),
        'name'                => trim($_POST['name'] ?? ''),
        'email'               => trim($_POST['email'] ?? ''),
        'phone'               => trim($_POST['phone'] ?? ''),
        'adress'              => trim($_POST['adress'] ?? ''),
        'postal_adress'       => trim($_POST['postal_adress'] ?? ''),
        'password'            => $_POST['password'] ?? ''
    ];


    if (editCustomer($customersData)) {
        $message = "Customer updated successfully!";
    } else {
        $message = "Failed to update customer.";
    }
}




//delete customer
if (isset($_GET['delete'])) {
    $customer_id = (int)$_GET['delete'];

    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindParam(':id', $customer_id, PDO::PARAM_INT);
    $stmt->execute();

    header('location:' . $_SERVER['PHP_SELF'] . '?deleted=1');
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
            <li><a href="../cars.php">Cars</a></li>
            <li><a href="bookings.php">Bookings</a></li>
        </ul>

        <ul class="nav-right">
            <li><a href="index_admin.php">Home</a></li>
            <li><a href="../../logout.php">Log out</a></li>

        </ul>
    </nav>


    <h1>Customers</h1>

    <?php if (isset($_GET['edit'])): ?>
        <?php
        $customer_id = (int)$_GET['edit'];
        $customer = getCustomerById($customer_id);
        ?>
        <?php if ($customer): ?>

            <div class="form_container">

                <h2>Edit Customer</h2>
                <form method="post" action="" class="add-employee-form">

                    <p class="form-description">Fill in the details below to edit the customer.</p>
                    <input type="hidden" name="customer_id" value="<?php echo (int)$customer['id']; ?>">
                    <label for="name">Name:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                    <label for="email">Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                    <label for="phone">Phone:</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>">
                    <label for="adress">Address:</label>
                    <input type="text" name="adress" value="<?php echo htmlspecialchars($customer['adress'] ?? ''); ?>">
                    <label for="postal_adress">Postal Code:</label>
                    <input type="text" name="postal_adress" value="<?php echo htmlspecialchars($customer['postal_adress'] ?? ''); ?>">
                    <label for="password">New Password (leave blank to keep current):</label>
                    <input type="password" id="password" name="password" placeholder="Optional">
                    <button class="btn" type="submit" name="update_customer">Update Customer</button>

                </form>
            </div>

        <?php else: ?>
            <p>Customer not found.</p>
        <?php endif; ?>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Postal Code</th>
                <th>Edit</th>
                <th>Delete</th>

            </tr>
        </thead>
        <tbody>
            <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="7">No customers found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?php echo (int)$customer['id']; ?></td>
                        <td><?php echo htmlspecialchars($customer['name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone'] ?? 'No phone'); ?></td>
                        <td><?php echo htmlspecialchars($customer['adress'] ?? 'No address'); ?></td>
                        <td><?php echo htmlspecialchars($customer['postal_adress'] ?? 'No postal address'); ?></td>

                        <td>
                            <a href="customer.php?edit=<?php echo (int)$customer['id']; ?>">Edit</a>
                        </td>

                        <td>
                            <a href="customer.php?delete=<?php echo (int)$customer['id']; ?>" onclick="return confirm('Are you sure you want to delete this customer?')">Delete</a>
                        </td>

                    </tr>

                <?php endforeach; ?>
            <?php endif; ?>
            
        </tbody>
    </table>





</body>

</html>