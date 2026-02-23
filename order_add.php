<?php
include "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['add'])){
    $product_id = $_POST['product_id'];
    $quantity   = $_POST['quantity'];

    // Fetch product safely
    $result = $conn->query("SELECT price FROM products WHERE id=$product_id");
    $product = $result ? $result->fetch_assoc() : null;

    // If product does not exist, stop
    if(!$product){
        die("Invalid Product ID");
    }

    $total = $product['price'] * $quantity;
    $user_id = $_SESSION['user_id'];

    $conn->query("INSERT INTO orders(user_id,product_id,quantity,total_price)
                  VALUES('$user_id','$product_id','$quantity','$total')");

    header("Location: orders.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Order</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    min-height:100vh;
    background:#f5f7fb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:"Segoe UI", sans-serif;
}

.card-box{
    background:#fff;
    width:420px;
    padding:35px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

.card-box h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
}

.form-control{
    border-radius:10px;
    padding:12px;
}

.btn-round{
    border-radius:30px;
    padding:10px;
}

.back-link{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="card-box">

    <h2>
        <i class="fa-solid fa-cart-shopping text-success"></i>
        Add Order
    </h2>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Product ID</label>
            <input type="number" name="product_id" class="form-control"
                   placeholder="Enter product ID" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control"
                   placeholder="Enter quantity" required>
        </div>

        <div class="d-grid">
            <button name="add" class="btn btn-success btn-round">
                <i class="fa-solid fa-plus"></i> Add Order
            </button>
        </div>

    </form>

    <a href="orders.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Orders
    </a>

</div>

</body>
</html>