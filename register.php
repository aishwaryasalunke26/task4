<?php
include "db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];   // LOGIC NOT CHANGED
    $role = "user";

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($check->num_rows > 0){
        $msg = "Email already exists!";
    } else {

        $conn->query("INSERT INTO users (name,email,password,role) 
                      VALUES ('$name','$email','$password','$role')");

        $msg = "Registration successful! Now login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#141e30,#243b55);
}

.card{
    width:420px;
    padding:35px 40px;
    border-radius:18px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(18px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.45);
    color:white;
}

.card h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:0.5px;
}

.input-group{
    margin-bottom:15px;
}

input{
    width:100%;
    padding:12px 14px;
    border-radius:10px;
    border:none;
    outline:none;
    font-size:14px;
}

input[type="text"],
input[type="email"],
input[type="password"]{
    background:rgba(255,255,255,0.95);
}

input::placeholder{
    color:#777;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(to right,#4facfe,#00f2fe);
    color:white;
    font-weight:600;
    font-size:15px;
    cursor:pointer;
    transition:0.3s ease;
}

button:hover{
    transform:translateY(-1px);
    opacity:0.9;
}

.message{
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
    font-size:14px;
}

.success{
    background:#28a745;
}

.error{
    background:#dc3545;
}

.links{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

.links a{
    color:#ffffff;
    text-decoration:none;
    font-weight:500;
}

.links a:hover{
    text-decoration:underline;
}

.toggle{
    font-size:13px;
    cursor:pointer;
    color:#ddd;
    margin-top:6px;
    user-select:none;
}
</style>

<script>
function togglePassword(){
    var x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</head>
<body>

<div class="card">
    <h2>Create Account 🚀</h2>

    <?php if($msg != ""): ?>
        <div class="message <?= strpos($msg,'successful') !== false ? 'success' : 'error' ?>">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <input type="text" name="name" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <div class="toggle" onclick="togglePassword()">👁 Show / Hide Password</div>
        </div>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="links">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

</body>
</html>