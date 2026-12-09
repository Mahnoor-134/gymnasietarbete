<?php

//require_once 'config/db.php';
require_once __DIR__ . '/config/db.php';

function addUser($felt)
{
    global $taxi;
    $sql = "INSERT INTO employee(username, name, email, password,  role) 
    VALUES (:username, :name, :email, :password, :role)";


    $stmt = $taxi->prepare($sql);

    // $hashedPassword = password_hash($felt['password'], PASSWORD_DEFAULT);

    $stmt->bindValue(':username', $felt['username']);
    $stmt->bindValue(':name', $felt['name']);
    $stmt->bindValue(':email', $felt['email']);
    $stmt->bindValue(':password', $felt['password']);
    // $stmt->bindValue(':telefon', $felt['telefon']);
    $stmt->bindValue(':role', $felt['role']);


    try {
        $stmt->execute();
        return true;
    } catch (PDOException $e) {
        return false;
    }
    //  try {
    //    return $stmt->execute();
    //} catch (PDOException $e) {
    // Visar det riktiga felet från MySQL
    //    die("Databasfel: " . $e->getMessage());
    //}
}


function login($username, $password)
{
    global $taxi;

    $sql = "SELECT * FROM employee WHERE username = :username ";

    $stmt = $taxi->prepare($sql);
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    $users = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($users && password_verify($password, $users['password'])) {
        return $users;
    } else {
        return false;
    }
}



//ändra information om användaren
function editUser($felt)
{
    global $taxi;

    if (!empty($felt['password'])) {


        $sql = "
    UPDATE employee 
    SET name =:name,
        email=:email,
        password=:password
         Where username=:username";

        $stmt = $taxi->prepare($sql);

        $hashedPassword = password_hash($felt['password'], PASSWORD_DEFAULT);

        $stmt->bindValue(':name', $felt['name']);
        $stmt->bindValue(':email', $felt['email']);
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':username', $felt['username']);
    } else {
        $sql = "
    UPDATE employee 
    SET name =:name,
        email=:email
         Where username=:username";

        $stmt = $taxi->prepare($sql);

        $stmt->bindValue(':name', $felt['name']);
        $stmt->bindValue(':email', $felt['email']);
        $stmt->bindValue(':username', $felt['username']);
    }

    return ($stmt->execute());
}
/*function getUser($username)
{
    global $taxi;
   // $sql = "SELECT * FROM users WHERE username = :username ";
 $sql = "SELECT * FROM users";

    $stmt = $taxi->prepare($sql);
  //  $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
  //  return $stmt->fetch(PDO::FETCH_ASSOC);
  return $stmt;
}*/
function deleteUser($username)
{
    global $taxi;

    $sql = "DELETE FROM employee WHERE username = :username";

    $stmt = $taxi->prepare($sql);

    $stmt->bindValue(':username', $username);

    return $stmt->execute();
}

function getUsers()
{
    global $taxi;
    $sql = "select * from employee";

    $stmt = $taxi->prepare($sql);
    $stmt->execute();
    return $stmt;
}

function SearchUser($username)
{

    global $taxi;
    $sql = "SELECT * FROM employee WHERE username = :username ";

    $stmt = $taxi->prepare($sql);
    $stmt->execute([':username' => $username]);
    return $stmt;
}

//car

function getCars()
{
    global $taxi;
    $sql = "SELECT * FROM cars ORDER BY car_id ASC";

    $stmt = $taxi->prepare($sql);
    $stmt->execute();
    return $stmt;
}
function addCar($car)
{
    global $taxi;
    $sql = "INSERT INTO cars(car_model, car_brand, car_year, car_color, meter_reading, number_of_rental_days, price_per_day, included_km_per_day, extra_km_price, image) 
    VALUES (:car_model, :car_brand, :car_year, :car_color, :meter_reading, :number_of_rental_days, :price_per_day, :included_km_per_day, :extra_km_price, :image)";

    $stmt = $taxi->prepare($sql);

    $stmt->bindValue(':car_model', $car['car_model']);
    $stmt->bindValue(':car_brand', $car['car_brand']);
    $stmt->bindValue(':car_year', $car['car_year'], PDO::PARAM_INT);
    $stmt->bindValue(':car_color', $car['car_color']);
    $stmt->bindValue(':meter_reading', $car['meter_reading'], PDO::PARAM_INT);
    $stmt->bindValue(':number_of_rental_days', $car['number_of_rental_days'], PDO::PARAM_INT);
    $stmt->bindValue(':price_per_day', $car['price_per_day']);
    $stmt->bindValue(':included_km_per_day', $car['included_km_per_day'], PDO::PARAM_INT);
    $stmt->bindValue(':extra_km_price', $car['extra_km_price']);
    $stmt->bindValue(':image', $car['image']);

    try {
        return $stmt->execute();
    } catch (PDOException $e) {
        die("Database error in addCar: " . $e->getMessage());
    }
}

function deleteCar($car_id)
{
    global $taxi;
    $sql = "DELETE FROM cars WHERE car_id = :car_id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindValue(':car_id', $car_id, PDO::PARAM_INT);
    return $stmt->execute();
}

function calculate_total_price($number_of_rental_days, $price_per_day, $included_km_per_day, $extra_km_price, $total_km_driven, $with_driver = false)
{
    $base_price = $number_of_rental_days * $price_per_day;
    $extra_km = max(0, $total_km_driven - ($number_of_rental_days * $included_km_per_day));
    $extra_km_cost = $extra_km * $extra_km_price;

    $driver_cost = $with_driver ? ($number_of_rental_days * 500) : 0; // Assuming a fixed cost of 500 SEK per day for the driver

    return $base_price + $extra_km_cost + $driver_cost;
}

function get_Driver()
{

    global $taxi;

    $sql = "SELECT id, name FROM employee WHERE role = 'Employee' ORDER BY name ASC";
    $stmt = $taxi->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function Get_car_by_id($car_id)
{
    global $taxi;
    $sql = "SELECT * FROM cars WHERE car_id = :car_id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindValue(':car_id', $car_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function edit_car($car)
{
    global $taxi;
    $imageSQL = !empty($car['image']) ? ", image = :image" : "";
    $sql = "UPDATE cars 
            SET car_model = :car_model,
                car_brand = :car_brand,
                car_year = :car_year,
                car_color = :car_color,
                meter_reading = :meter_reading,
                number_of_rental_days = :number_of_rental_days,
                price_per_day = :price_per_day,
                included_km_per_day = :included_km_per_day,
                extra_km_price = :extra_km_price
                $imageSQL

            WHERE car_id = :car_id";

    $stmt = $taxi->prepare($sql);

    $stmt->bindValue(':car_model', $car['car_model']);
    $stmt->bindValue(':car_brand', $car['car_brand']);
    $stmt->bindValue(':car_year', $car['car_year'], PDO::PARAM_INT);
    $stmt->bindValue(':car_color', $car['car_color']);
    $stmt->bindValue(':meter_reading', $car['meter_reading'], PDO::PARAM_INT);
    $stmt->bindValue(':number_of_rental_days', $car['number_of_rental_days'], PDO::PARAM_INT);
    $stmt->bindValue(':price_per_day', $car['price_per_day']);
    $stmt->bindValue(':included_km_per_day', $car['included_km_per_day'], PDO::PARAM_INT);
    $stmt->bindValue(':extra_km_price', $car['extra_km_price']);
    $stmt->bindValue(':car_id', $car['car_id'], PDO::PARAM_INT);

    if (!empty($car['image'])) {
        $stmt->bindValue(':image', $car['image']);
    }
    return ($stmt->execute());
}

function getBookings()
{
    global $taxi;
    $sql = "SELECT 
                resor.id AS booking_id,
                CONCAT(resor.date, ' ', LEFT(resor.time, 5)) AS date_time,
                resor.status,
                resor.employee_id,
                users.name AS customer_name,
                CONCAT(cars.car_brand, ' ', cars.car_model) AS car_model,
                employee.name AS driver_name,
                COALESCE(payment.amount, cars.price_per_day) AS total_price
            FROM resor
            INNER JOIN users ON resor.user_id = users.id
            INNER JOIN cars ON resor.cars_id = cars.car_id
            LEFT JOIN employee ON resor.employee_id = employee.id
            LEFT JOIN payment ON payment.resa_id = resor.id
            ORDER BY resor.date DESC, resor.time DESC";
    $stmt = $taxi->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function uppdate_booking($resa_id, $status, $employee_id = null)
{

    global $taxi;

    $sql = "UPDATE resor SET status = :status, employee_id = :employee_id WHERE id = :resa_id";

    $stmt = $taxi->prepare($sql);
    $stmt->bindValue(':status', $status);
    $stmt->bindValue(':employee_id', $employee_id, $employee_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $stmt->bindValue(':resa_id', (int) $resa_id, PDO::PARAM_INT);

    return $stmt->execute();
}


function getCustomers()
{
    global $taxi;
    $sql = "SELECT 
                users.id ,
                users.name,
                users.email,
                users.phone,
                users.adress,
                users.postal_adress,
                COUNT(resor.id) AS total_bookings
            FROM users
            LEFT JOIN resor ON resor.user_id = users.id
            GROUP BY users.id, users.name, users.email, users.phone, users.adress, users.postal_adress
            ORDER BY total_bookings DESC";

    $stmt = $taxi->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function editCustomer($felt)
{
    global $taxi;

    if (!empty($felt['password'])) {


        $sql = "
    UPDATE users 
    SET name =:name,
        email=:email,
        phone=:phone,
        password=:password,
        adress=:adress,
        postal_adress=:postal_adress

         Where id=:id";

        $stmt = $taxi->prepare($sql);

        $hashedPassword = password_hash($felt['password'], PASSWORD_DEFAULT);

        $stmt->bindValue(':name', $felt['name']);
        $stmt->bindValue(':email', $felt['email']);
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':id', $felt['customer_id']);
        $stmt->bindValue(':adress', $felt['adress']);
        $stmt->bindValue(':postal_adress', $felt['postal_adress']);
    } else {
        $sql = "
    UPDATE users 
    SET name =: name,
        email =: email,
        phone =: phone,
        adress =: adress,
        postal_adress = :postal_adress
         Where id =: id";

        $stmt = $taxi->prepare($sql);

        $stmt->bindValue(':name', $felt['name']);
        $stmt->bindValue(':email', $felt['email']);
        $stmt->bindValue(':phone', $felt['phone']);
        $stmt->bindValue(':adress', $felt['adress']);
        $stmt->bindValue(':postal_adress', $felt['postal_adress']);
        $stmt->bindValue(':id', (int)$felt['id'], PDO::PARAM_INT);
    }

    return ($stmt->execute());
}

function getCustomerById($customer_id)
{
    global $taxi;
    $sql = "SELECT * FROM users WHERE id = :customer_id";
    $stmt = $taxi->prepare($sql);
    $stmt->bindValue(':customer_id', (int)$customer_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}