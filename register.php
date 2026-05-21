<?php
// DB Connection
$conn = new mysqli("localhost", "root", "", "fruit_veg");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

// Register Logic
if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $msg = "Email already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if($stmt->execute()){
            $msg = "Registered Successfully!";
        } else {
            $msg = "Error: " . $conn->error;
        }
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
            font-family: Arial;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg,#4facfe,#00f2fe);
        }

        .box{
            background:#fff;
            padding:30px;
            border-radius:10px;
            width:320px;
            text-align:center;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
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
            margin:10px 0;
            color:green;
        }

        .error{
            color:red;
        }

        a{
            text-decoration:none;
            color:#007bff;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Register</h2>

    <?php if($msg != "") echo "<p class='msg'>$msg</p>"; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button name="register">Register</button>
    </form>

    <p style="margin-top:15px;">
        Already have account? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>