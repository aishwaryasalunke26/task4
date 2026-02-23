<?php
include "db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔴 SAME LOGIC (UNCHANGED)
    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];

        if($user['role'] == 'admin'){
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#1d2b64,#f8cdda);
}

.card{
    width:400px;
    padding:40px;
    border-radius:20px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    color:white;
}

.card h2{
    text-align:center;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:15px;
}

input{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:none;
    outline:none;
}

input[type="email"],
input[type="password"]{
    background:rgba(255,255,255,0.9);
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#ff6a00;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#ff8800;
}

.error{
    background:#ff4d4d;
    padding:8px;
    border-radius:6px;
    text-align:center;
    margin-bottom:10px;
}

.links{
    text-align:center;
    margin-top:15px;
}

.links a{
    color:white;
    text-decoration:none;
}

.links a:hover{
    text-decoration:underline;
}

.toggle{
    font-size:13px;
    cursor:pointer;
    color:#eee;
    margin-top:5px;
}

.footer-text{
    text-align:center;
    font-size:12px;
    margin-top:15px;
    opacity:0.8;
}
</style>

<script>
function togglePassword(){
    var x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</head>
<body>

<div class="card">
    <h2>Welcome Back 👋</h2>

    <?php if($error != ""): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Enter Password" required>
            <div class="toggle" onclick="togglePassword()">👁 Show / Hide Password</div>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <div class="links">
        <p>Don't have account? <a href="register.php">Register</a></p>
    </div>

    <div class="footer-text">
        Task Management System © 2026
    </div>
</div>

</body>
</html>
