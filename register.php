<?php

include "db.php";

if(isset($_POST['register'])){

    $username = $_POST['username'];

    $email = $_POST['email'];

    $password = $_POST['password'];

    $sql = "INSERT INTO users(username,email,password)
    VALUES('$username','$email','$password')";

    mysqli_query($conn,$sql);

    echo "<script>

    alert('Registered Successfully');

    window.location.href='login.html';

    </script>";

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Register
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Arial;
}

.register-box{
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.title{
    text-align:center;
    margin-bottom:30px;
    color:#001f3f;
    font-weight:bold;
}

.form-control{
    height:50px;
    border-radius:10px;
}

.btn-register{
    background:#001f3f;
    color:white;
    height:50px;
    border:none;
    border-radius:10px;
    width:100%;
    font-size:18px;
    font-weight:bold;
}

.btn-register:hover{
    background:#003366;
}

.login-link{
    text-align:center;
    margin-top:20px;
}

.login-link a{
    text-decoration:none;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center align-items-center"
style="height:100vh;">

<div class="col-md-5">

<div class="register-box">

<h2 class="title">
Create Account
</h2>

<form method="POST">

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Enter Username"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Enter Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Enter Password"
required>

<button type="submit"
name="register"
class="btn-register">

Register

</button>

</form>

<div class="login-link">

Already have account?

<a href="login.html">

Login

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>