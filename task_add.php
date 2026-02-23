<?php
include "db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['add'])) {
    $title  = $_POST['title'];
    $status = $_POST['status'];

    $conn->query("INSERT INTO tasks (title, status) VALUES ('$title','$status')");

    header("Location: tasks.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Task</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:"Segoe UI", sans-serif;
}

.container{
    max-width:500px;
    margin:70px auto;
}

.card{
    border:none;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.card-header{
    background:#ffffff;
    border-bottom:1px solid #eee;
    font-weight:600;
}

.btn-round{
    border-radius:25px;
    padding:8px 22px;
}
</style>
</head>

<body>

<div class="container">

<div class="card">
    <div class="card-header">
        <i class="fa-solid fa-plus"></i> Add Task
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <a href="tasks.php" class="btn btn-secondary btn-round">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>

                <button type="submit" name="add" class="btn btn-success btn-round">
                    <i class="fa-solid fa-check"></i> Add Task
                </button>
            </div>

        </form>

    </div>
</div>

</div>

</body>
</html>
