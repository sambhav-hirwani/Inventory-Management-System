<?php
session_start();
include 'db.php';

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $query = "UPDATE products 
              SET product_name='$name', quantity='$quantity', price='$price' 
              WHERE id='$id'";
    mysqli_query($conn, $query);

    header("Location: view_products.php");
}

$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Update Product</h2>

<form method="POST">
    Product Name:
    <input type="text" name="name" class="form-control" 
    value="<?php echo $product['product_name']; ?>" required><br>

    Quantity:
    <input type="number" name="quantity" class="form-control" 
    value="<?php echo $product['quantity']; ?>" required><br>

    Price:
    <input type="number" step="0.01" name="price" class="form-control" 
    value="<?php echo $product['price']; ?>" required><br>

    <button type="submit" name="update" class="btn btn-success">Update</button>
</form>

<br>
<a href="view_products.php">Back</a>

</body>
</html>
