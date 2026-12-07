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
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <nav class="nav">
        <ul>
            <?php if ($_SESSION['role'] === 'Admin'): ?>
                <li><a href="admin/index_admin.php">Admin homepage</a></li>
                <li><a href="admin/car_admin.php">Manage Cars</a></li>
            <?php else: ?>
                <li><a href="employee/index_employee.php">Employee Dashboard</a></li>
            <?php endif; ?>
            <li><a href="../logout.php">Logga ut</a></li>
           
        </ul>
    </nav>

    <h1> Available Cars</h1>

    <div class="car-grid">
        <?php while ($car = $cars->fetch(PDO::FETCH_ASSOC)): 
            $base_cost = calculate_total_price(
            $car['number_of_rental_days'],
            $car['price_per_day'],
            $car['included_km_per_day'],
            $car['extra_km_price'],
            0
            );
            $image = !empty($car['image']) ? $car['image'] : 'default-car.jpg';
         
             ?>

            <div class="car-card">
                <p><strong><?= htmlspecialchars($car['car_brand'] . ' ' . $car['car_model']) ?></strong> — <?= htmlspecialchars($car['price_per_day']) ?> kr/dag</p>

               <img src="../uploads/<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($car['car_model']) ?>">

                <div class="card-buttons">
                    <button type="button" onclick="info(this)" class="btn">Mer</button>

                    <?php if ($_SESSION['role'] === 'Admin'): ?>
                        <a href="admin/car_admin.php?edit_id=<?= (int)$car['car_id'] ?>" class="btn">Edit Car</a>
                    <?php endif; ?>
                </div>

                <div class="merInfo">
                    <p>Årsmodell: <?= htmlspecialchars($car['car_year']) ?> | Färg: <?= htmlspecialchars($car['car_color']) ?></p>
                    <p>Mätarställning: <?= htmlspecialchars($car['meter_reading']) ?> km</p>
                    <p>Inkluderat: <?= htmlspecialchars($car['included_km_per_day']) ?> km/dag (Extra: <?= htmlspecialchars($car['extra_km_price']) ?> kr/km)</p>
                    <p>Grundpris (<?= (int)$car['number_of_rental_days'] ?> dagar): <strong><?= number_format($base_cost, 2) ?> SEK</strong></p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script>
        function info(button) {
            const card = button.closest('.car-card');
            const merInfo = card.querySelector('.merInfo');
            if (merInfo.style.display === 'block') {
                merInfo.style.display = 'none';
                button.textContent = 'Mer';
            } else {
                merInfo.style.display = 'block';
                button.textContent = 'Mindre';
            }
        }
    </script>

</body>

</html>