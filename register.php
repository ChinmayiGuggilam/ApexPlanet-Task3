<?php
include "config.php";

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);

if($stmt->execute()){
    echo "<script>alert('Registration Successful');</script>";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar fixed-top navbar-expand-lg">
<div class="container">
<a class="navbar-brand text-white" href="#">ChinmayiWeb</a>
</div>
</nav>

<div class="main-content container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card p-4">
<h3 class="text-center">Register</h3>

<form method="POST">
<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button type="submit" name="register" class="btn btn-custom w-100">Register</button>
</form>

<p class="text-center mt-3">
Already have account? <a href="login.php">Login here</a>
</p>

</div>
</div>
</div>
</div>

<footer>© 2026 Chinmayi</footer>
</body>
</html>