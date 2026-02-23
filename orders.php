<?php
include "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM orders");
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<style>
body{
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #eef2f7, #f8f9fb);
    margin:0;
    padding:0;
}

.container{
    width:90%;
    max-width:1100px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#333;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn{
    padding:10px 18px;
    text-decoration:none;
    color:white;
    border-radius:6px;
    font-size:14px;
    transition:0.3s ease;
}

.btn:hover{
    transform:translateY(-1px);
    opacity:0.95;
}

.btn-back{
    background:#6c757d;
}

.btn-add{
    background:#28a745;
}

.btn-delete{
    background:#e74c3c;
    padding:6px 12px;
    font-size:13px;
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:8px;
}

th, td{
    padding:14px;
    text-align:center;
}

th{
    background:#007bff;
    color:white;
    font-weight:600;
}

tr{
    border-bottom:1px solid #eee;
}

tr:last-child{
    border-bottom:none;
}

tr:nth-child(even){
    background:#fafafa;
}

tr:hover{
    background:#f1f5ff;
}

.price{
    font-weight:600;
    color:#2c3e50;
}

.footer{
    text-align:center;
    margin-top:25px;
}

.logout-btn{
    background:#343a40;
}
</style>
</head>
<body>

<div class="container">

<h2>📦 Orders Management</h2>

<div class="top-bar">
    <a href="dashboard.php" class="btn btn-back">⬅ Back</a>
    <a href="order_add.php" class="btn btn-add">➕ Add Order</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Product ID</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Action</th>
</tr>

<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['product_id'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>₹<?= $row['total_price'] ?></td>
        <td>
            <a href="order_delete.php?id=<?= $row['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="5" style="text-align:center;">No orders found</td>
    </tr>
<?php endif; ?>
</table>

<div class="footer">
    <a href="logout.php" class="btn logout-btn">🚪 Logout</a>
</div>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>

</body>
</html>