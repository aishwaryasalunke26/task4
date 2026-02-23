<?php
include "db.php";

$result = $conn->query("SELECT * FROM tasks");
?>

<!DOCTYPE html>
<html>
<head>
<title>Tasks</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:"Segoe UI", sans-serif;
}

.container{
    max-width:900px;
    margin-top:50px;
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

.table th{
    background:#007bff;
    color:white;
    text-align:center;
}

.table td{
    text-align:center;
    vertical-align:middle;
}

.btn-round{
    border-radius:25px;
    padding:6px 18px;
}
</style>
</head>

<body>

<div class="container">

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="fa-solid fa-list-check"></i> Tasks
        </span>
        <a href="task_add.php" class="btn btn-success btn-sm btn-round">
            <i class="fa-solid fa-plus"></i> Add Task
        </a>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['title'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a href="task_delete.php?id=<?= $row['id'] ?>"
                       class="btn btn-danger btn-sm btn-round"
                       onclick="return confirm('Delete this task?')">
                        <i class="fa-solid fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>
</div>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>

</body>
</html>