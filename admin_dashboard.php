<?php
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    die("Access Denied - You are not Admin");
}
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$totalTasks = $conn->query("SELECT COUNT(*) as total FROM tasks")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6fb;
    font-family:"Segoe UI", sans-serif;
}

/* Navbar */
.navbar{
    background:linear-gradient(135deg,#1e1e2f,#2b2b45);
    box-shadow:0 4px 15px rgba(0,0,0,0.2);
}

.navbar-brand{
    font-weight:700;
    letter-spacing:0.5px;
}

/* Cards */
.stat-card{
    border-radius:20px;
    padding:28px 20px;
    color:white;
    box-shadow:0 12px 35px rgba(0,0,0,0.12);
    transition:0.35s ease;
}

.stat-card:hover{
    transform:translateY(-6px);
}

/* Icons */
.stat-icon{
    font-size:42px;
    opacity:0.9;
    margin-bottom:10px;
}

/* Buttons */
.btn-round{
    border-radius:30px;
    padding:10px 26px;
    font-weight:500;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand">
        <i class="fa-solid fa-shield-halved"></i> Admin Panel
    </span>

    <a href="logout.php" class="btn btn-danger btn-sm btn-round">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</nav>

<div class="container mt-5">

<!-- Stats -->
<div class="row g-4 text-center mb-5">

    <div class="col-md-3">
        <div class="stat-card bg-primary">
            <div class="stat-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <h6>Total Users</h6>
            <h2 class="fw-bold"><?= $totalUsers ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-success">
            <div class="stat-icon">
                <i class="fa-solid fa-box"></i>
            </div>
            <h6>Total Products</h6>
            <h2 class="fw-bold"><?= $totalProducts ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-warning text-dark">
            <div class="stat-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h6>Total Orders</h6>
            <h2 class="fw-bold"><?= $totalOrders ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card bg-danger">
            <div class="stat-icon">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <h6>Total Tasks</h6>
            <h2 class="fw-bold"><?= $totalTasks ?></h2>
        </div>
    </div>

</div>

<!-- Actions -->
<div class="d-flex flex-wrap gap-3 justify-content-center">

    <a href="admin_users.php" class="btn btn-dark btn-round">
        <i class="fa-solid fa-users-gear"></i> Manage Users
    </a>

    <a href="admin_orders_analytics.php" class="btn btn-info btn-round text-white">
        <i class="fa-solid fa-chart-line"></i> View Analytics
    </a>

    <a href="dashboard.php" class="btn btn-secondary btn-round">
        <i class="fa-solid fa-user"></i> User Dashboard
    </a>

</div>

</div>
<div class="text-center mt-4">
    <a href="javascript:history.back()" class="btn btn-secondary btn-round">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>
</div>
</body>
</html>