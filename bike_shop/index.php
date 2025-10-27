<?php
require __DIR__ . '/functions.php';

$DB_HOST = 'localhost';
$DB_NAME = 'bikeshop';
$DB_USER = 'root';
$DB_PASS = '';

function db()
{
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    $dsn = "mysql:host=$DB_HOST; dbname=$DB_NAME";
    return new PDO($dsn, $DB_USER, $DB_PASS);
}
$pdo = db();

$customers = sqlAllCustomers();
$customers = $pdo->query($customers);
$data = $customers->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Shop</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <header>OTC Bike Shop</header>

    <nav>
        <a href="index.php?report=available">Available Bikes</a> |
        <a href="index.php?report=top3">Top 3 Bikes by Hourly Rate</a> |
        <a href="index.php?report=open">Open Rentals</a> |
        <a href="index.php?report=multi">Rentals + Customers + Bikes (JOIN)</a>
        <a href="index.php?report=customers">All Customers (sorted by last, first)</a>
        <a href="index.php?report=completed">Completed Rentals (DateTime)</a>
    </nav>
    <?php foreach ($data as $key)?>
    <p> <?= $data['customer_id'] ?></p>
</body>

</html>