<?php
include "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(isset($_POST['add'])){

    $name  = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image = "";

    if(!empty($_FILES['image']['name'])){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
    }

    $conn->query("INSERT INTO products(name,price,stock,image)
                  VALUES('$name','$price','$stock','$image')");

    header("Location: products.php");
    exit;
}
?>
<?php
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")
                      ->fetch_assoc()['total'];

$totalOrders   = $conn->query("SELECT COUNT(*) AS total FROM orders")
                      ->fetch_assoc()['total'];

$totalTasks    = $conn->query("SELECT COUNT(*) AS total FROM tasks")
                      ->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fb;
    min-height:100vh;
    font-family:"Segoe UI", sans-serif;
    color:#333;
}

/* Navbar */
.navbar{
    background:#ffffff !important;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
}

.navbar-brand{
    font-weight:700;
    color:#0d6efd !important;
    font-size:18px;
}

/* Welcome text */
.user-name{
    font-weight:500;
}

/* Stat Cards */
.stat-card{
    background:white;
    border-radius:18px;
    padding:24px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    transition:0.3s ease;
}

.stat-card:hover{
    transform:translateY(-4px);
}

/* Main Cards */
.card-ui{
    background:white;
    border-radius:20px;
    padding:30px 25px;
    text-align:center;
    box-shadow:0 12px 35px rgba(0,0,0,0.08);
    transition:0.35s ease;
    height:100%;
}

.card-ui:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 45px rgba(0,0,0,0.12);
}

/* Icons */
.icon{
    font-size:42px;
    margin-bottom:12px;
}

/* Buttons */
.btn-round{
    border-radius:30px;
    padding:9px 26px;
    font-size:14px;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg px-4 py-3">
    <span class="navbar-brand">
        <i class="fa-solid fa-layer-group"></i> Task4 Dashboard
    </span>

    <div class="ms-auto">
        <span class="me-3 user-name">
            <i class="fa-solid fa-user"></i>
            <?= $_SESSION['name']; ?>
        </span>
        <a href="logout.php" class="btn btn-danger btn-sm btn-round">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

<!-- Stats -->
<div class="row g-4 mb-5">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon text-primary">
                <i class="fa-solid fa-box"></i>
            </div>
            <h6 class="text-muted">Total Products</h6>
            <h3 class="fw-bold"><?= $totalProducts ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon text-success">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h6 class="text-muted">Total Orders</h6>
            <h3 class="fw-bold"><?= $totalOrders ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon text-warning">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <h6 class="text-muted">Total Tasks</h6>
            <h3 class="fw-bold"><?= $totalTasks ?></h3>
        </div>
    </div>

</div>

<!-- Main Cards -->
<div class="row g-4 text-center">

    <div class="col-md-4">
        <div class="card-ui">
            <div class="icon text-primary">
                <i class="fa-solid fa-box"></i>
            </div>
            <h4 class="fw-semibold">Products</h4>
            <p class="text-muted">
                Manage your product inventory easily.
            </p>
            <a href="products.php" class="btn btn-primary btn-round">
                <i class="fa-solid fa-gear"></i> Manage
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-ui">
            <div class="icon text-success">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h4 class="fw-semibold">Orders</h4>
            <p class="text-muted">
                Track and manage customer orders.
            </p>
            <a href="orders.php" class="btn btn-success btn-round">
                <i class="fa-solid fa-gear"></i> Manage
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-ui">
            <div class="icon text-warning">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <h4 class="fw-semibold">Tasks</h4>
            <p class="text-muted">
                Organize and monitor your tasks.
            </p>
            <a href="tasks.php" class="btn btn-warning btn-round">
                <i class="fa-solid fa-gear"></i> Manage
            </a>
        </div>
    </div>

</div>
<a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>

</body>
</html>