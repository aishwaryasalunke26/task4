<?php
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    die("Access Denied");
}

// Orders Per Day
$ordersPerDay = $conn->query("
   SELECT order_date as date, COUNT(*) as total
FROM orders
GROUP BY order_date
ORDER BY order_date ASC
");

// Active Users (Users who placed orders)
$activeUsers = $conn->query("
    SELECT COUNT(DISTINCT product_id) as active
    FROM orders
")->fetch_assoc()['active'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Analytics</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6fb;
    font-family:"Segoe UI", sans-serif;
}

/* Page Card */
.page-card{
    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* Table */
.table thead{
    background:#0d6efd;
    color:white;
}

.table tbody tr:hover{
    background:#f1f4ff;
}

/* Stat Card */
.stat-card{
    background:linear-gradient(135deg,#17a2b8,#138496);
    color:white;
    border-radius:16px;
    padding:25px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.stat-card i{
    font-size:40px;
    margin-bottom:10px;
}

/* Buttons */
.btn-round{
    border-radius:25px;
    padding:8px 22px;
}
</style>
</head>

<body>

<div class="container mt-5">

<div class="page-card">

    <h2 class="mb-4">
        <i class="fa-solid fa-chart-line text-primary"></i> Analytics
    </h2>

    <!-- Orders Per Day -->
    <h5 class="mb-3">📅 Orders Per Day</h5>

    <div class="table-responsive mb-4">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Total Orders</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $ordersPerDay->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['date'] ?></td>
                    <td>
                        <span class="badge bg-success fs-6">
                            <?= $row['total'] ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Active Users -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <i class="fa-solid fa-users"></i>
                <h6>Active Users</h6>
                <h2 class="fw-bold"><?= $activeUsers ?></h2>
            </div>
        </div>
    </div>

    <a href="admin_dashboard.php" class="btn btn-secondary btn-round">
        <i class="fa-solid fa-arrow-left"></i> Back
    </a>

</div>

</div>

</body>
</html>