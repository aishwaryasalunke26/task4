<?php
include "db.php";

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
<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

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
    background:white;
    padding:35px;
    border-radius:20px;
    width:420px;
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
    padding:10px 25px;
}

.back-link{
    display:block;
    text-align:center;
    margin-top:15px;
}
</style>
</head>

<body>

<div class="card-box">

    <h2>
        <i class="fa-solid fa-box text-primary"></i> Add Product
    </h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" placeholder="Enter price" required>
        </div>

        <div class="mb-3">
    <label class="form-label">Product Image</label>
    <input type="file" name="image" class="form-control">
</div>
        <div class="d-grid">
            <button name="add" class="btn btn-primary btn-round">
                <i class="fa-solid fa-plus"></i> Add Product
            </button>
        </div>

    </form>

    <a href="products.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Products
    </a>

</div>

</body>
</html>