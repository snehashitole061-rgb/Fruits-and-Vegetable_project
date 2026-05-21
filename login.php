<?php
session_start();

// DB Connection
$conn = new mysqli("localhost","root","","fruit_veg");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$msg = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $msg = "Wrong Password!";
        }
    } else {
        $msg = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login | Fruit Shop</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    /* 🔥 Background Image */
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('images/bg.jpg') no-repeat center center/cover;
}

.login-box{
    background: rgba(255,255,255,0.9);
    padding:30px;
    border-radius:10px;
    width:320px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

h2{
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
}

input:focus{
    border-color:#4facfe;
    outline:none;
}

button{
    width:100%;
    padding:12px;
    background:#4facfe;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#007bff;
}

.msg{
    color:red;
    margin-bottom:10px;
}

a{
    text-decoration:none;
    color:#007bff;
}
</style>

</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if($msg != "") echo "<p class='msg'>$msg</p>"; ?>

    <form method="post">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button name="login">Login</button>
    </form>

    <p style="margin-top:15px;">
        Don't have account? <a href="register.php">Register</a>
    </p>
</div>

</body>
</html>