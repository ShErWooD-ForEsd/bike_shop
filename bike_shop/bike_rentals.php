<?php
require __DIR__ . '/bike_shop/functions.php';
require __DIR__ . '/bike_shop/database.php';

$sql = sqlAllCustomers();
echo "<pre>$sql</pre>";

// $result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>