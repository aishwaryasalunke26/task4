<?php
include "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$min = isset($_GET['min']) ? $_GET['min'] : '';
$max = isset($_GET['max']) ? $_GET['max'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

// ---- FILTER CONDITION ----
$where = "WHERE name LIKE '%$search%'";

if($min != '' && $max != ''){
    $where .= " AND price BETWEEN $min AND $max";
}

$order = "";
if($sort == "low"){
    $order = " ORDER BY price ASC";
}elseif($sort == "high"){
    $order = " ORDER BY price DESC";
}

// Total records
$totalQuery = $conn->query("SELECT COUNT(*) as total FROM products $where");
$totalRows = $totalQuery->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch records
$result = $conn->query("SELECT * FROM products $where $order LIMIT $limit OFFSET $offset");

// Stock data for chart
$chartData = $conn->query("SELECT name, stock FROM products");
$productNames = [];
$productStocks = [];
while($row = $chartData->fetch_assoc()){
    $productNames[] = $row['name'];
    $productStocks[] = $row['stock'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container mt-4">

<h2 class="mb-3">Products (Total: <?= $totalRows ?>)</h2>

<form class="row mb-3">

<div class="col-md-3">
<input type="text" name="search" class="form-control"
placeholder="Search..." value="<?= $search ?>">
</div>

<div class="col-md-2">
<input type="number" name="min" class="form-control"
placeholder="Min Price" value="<?= $min ?>">
</div>

<div class="col-md-2">
<input type="number" name="max" class="form-control"
placeholder="Max Price" value="<?= $max ?>">
</div>

<div class="col-md-2">
<select name="sort" class="form-control">
<option value="">Sort</option>
<option value="low" <?= ($sort=="low")?'selected':'' ?>>Price Low→High</option>
<option value="high" <?= ($sort=="high")?'selected':'' ?>>Price High→Low</option>
</select>
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">Apply</button>
</div>

</form>

<a href="product_add.php" class="btn btn-success mb-3">Add Product</a>

<table class="table table-bordered table-striped shadow">
<tr class="table-dark">
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>

<td>
<?php if($row['image'] != ""): ?>
<img src="uploads/<?= $row['image'] ?>" width="60">
<?php else: ?>
No Image
<?php endif; ?>
</td>

<td><?= $row['name'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['stock'] ?></td>

<td>
<a href="product_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="product_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
<a href="cart_add.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Add to Cart</a>
</td>

</tr>
<?php endwhile; ?>
</table>

<!-- Pagination -->
<nav>
<ul class="pagination">
<?php for($i=1; $i<=$totalPages; $i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
<a class="page-link"
href="?page=<?= $i ?>&search=<?= $search ?>&min=<?= $min ?>&max=<?= $max ?>&sort=<?= $sort ?>">
<?= $i ?>
</a>
</li>
<?php endfor; ?>
</ul>
</nav>

<!-- Chart Section -->
<div class="card mt-5 shadow p-4">
<h4>Product Stock Chart</h4>
<canvas id="stockChart"></canvas>
</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>

<script>
const ctx = document.getElementById('stockChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($productNames) ?>,
        datasets: [{
            label: 'Stock',
            data: <?= json_encode($productStocks) ?>,
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>
