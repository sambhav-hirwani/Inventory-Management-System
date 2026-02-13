<?php
session_start();
include 'db.php';

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $query = "INSERT INTO products (product_name, quantity, price) 
              VALUES ('$name','$quantity','$price')";
    mysqli_query($conn, $query);

    echo "Product Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add Product</h2>

<form method="POST">
    Product Name:
    <input type="text" name="name" class="form-control" required><br>

    Quantity:
    <input type="number" name="quantity" class="form-control" required><br>

    Price:
    <input type="number" step="0.01" name="price" class="form-control" required><br>

    <button type="submit" name="add" class="btn btn-success">Add Product</button>
</form>

<br>
<a href="admin_dashboard.php">Back</a>

</body>
</html>
