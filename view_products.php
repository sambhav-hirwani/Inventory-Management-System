<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Product List</h2>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Quantity</th>
<th>Price</th>
<th>Last Updated</th>
<?php if($_SESSION['role']=='admin'){ ?>
<th>Actions</th>
<?php } ?>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr class="<?php echo ($row['quantity'] < 5) ? 'table-danger' : ''; ?>">
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['last_updated']; ?></td>

<?php if($_SESSION['role']=='admin'){ ?>
<td>
<a href="update_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
<?php } ?>

</tr>
<?php } ?>

</table>

<br>
<a href="<?php echo ($_SESSION['role']=='admin') ? 'admin_dashboard.php' : 'dashboard.php'; ?>">Back</a>

</body>
</html>
