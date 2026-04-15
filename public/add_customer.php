<?php

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validate
    if ($name === '') {
        $errors[] = 'Name is required';
    }

    if ($email === '') {
        $errors[] = 'Email is required';
    }

    if ($phone === '') {
        $errors[] = 'Phone is required';
    }

    if (empty($errors)) {
        $success = true;

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Customer</title>
</head>
<body>

<h1>Add Customer</h1>

<a href="/customers.php">← Back to Customers</a>

<?php if ($success): ?>
    <p style="color: green;">✅ Customer added successfully!</p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <ul style="color: red;">
        <?php foreach ($errors as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    <div>
        <label>Name:</label><br>
        <input type="text" name="name">
    </div>

    <div>
        <label>Email:</label><br>
        <input type="email" name="email">
    </div>

    <div>
        <label>Phone:</label><br>
        <input type="text" name="phone">
    </div>

    <div>
        <label>Address:</label><br>
        <input type="text" name="address">
    </div>

    <br>
    <button type="submit">Add Customer</button>
</form>

</body>
</html>