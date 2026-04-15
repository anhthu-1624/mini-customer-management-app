<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$customers = require __DIR__ . '/../22110215_PhamThiAnhThu_PHP_Lab01/src/Data/customers.php';
require __DIR__ . '/../src/Helpers/functions.php';

$totalCustomers = count($customers);
$activeCustomers = array_filter($customers, function ($c) {
    return getCustomerStatus($c) === 'Active';
});
$activeCount = count($activeCustomers);
$newCount = 0;
$activeCount = 0;
$loyalCount = 0;
$vipCount = 0;

foreach ($customers as $c) {
    $status = getCustomerStatus($c);

    if ($status === "New") $newCount++;
    elseif ($status === "Active") $activeCount++;
    elseif ($status === "Loyal") $loyalCount++;
    elseif ($status === "VIP") $vipCount++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
</head>
<body>

<h1>Customer Management</h1>

<a href="/index.php">← Back to Home</a> |
<a href="/add_customer.php">Add Customer</a>


<h2>Customer List</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Created At</th>
        <th>Status</th>
    </tr>

    <?php foreach ($customers as $customer): 
        $status = getCustomerStatus($customer);
        $color = getStatusColor($status);
    ?>
        <tr>
            <td><?= $customer['id'] ?></td>
            <td><?= e($customer['name']) ?></td>
            <td><?= e($customer['email']) ?></td>
            <td><?= e($customer['phone']) ?></td>
            <td><?= e($customer['address']) ?></td>
            <td><?= formatDate($customer['created_at']) ?></td>
            <td style="color: <?= $color ?>">
                <?= $status ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<h2>Statistics</h2>
<ul>
    <li>Total customers: <?= $totalCustomers ?></li>
    <li>New: <?= $newCount ?></li>
    <li>Active: <?= $activeCount ?></li>
    <li>Loyal: <?= $loyalCount ?></li>
    <li>VIP: <?= $vipCount ?></li>
</ul>

</body>
</html>