<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Admin Dashboard</h2>

<a href="add_product.php" class="btn btn-primary">Add Product</a>
<a href="view_products.php" class="btn btn-secondary">View Products</a>
<a href="logout.php" class="btn btn-danger">Logout</a>

</body>
</html>
