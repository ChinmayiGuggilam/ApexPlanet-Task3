<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$id = $_GET['id'];

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role_id = $_POST['role_id'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role_id=? WHERE id=?");
    $stmt->bind_param("ssii",$name,$email,$role_id,$id);
    $stmt->execute();

    header("Location: dashboard.php");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand text-white fw-bold" href="dashboard.php">Dashboard</a>
<a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</nav>

<div class="main-content">

<div class="container mt-5">
<div class="row justify-content-center align-items-center" style="min-height:70vh;">
<div class="col-12 col-md-6 col-lg-5">

<div class="card p-4">
<h3 class="text-center mb-4">Edit User</h3>

<form method="POST">

<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control"
value="<?= htmlspecialchars($user['name']) ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($user['email']) ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Role</label>
<select name="role_id" class="form-select">

<option value="1" <?= $user['role_id']==1 ? 'selected' : '' ?>>Admin</option>
<option value="2" <?= $user['role_id']==2 ? 'selected' : '' ?>>User</option>

</select>
</div>

<button type="submit" name="update" class="btn btn-custom w-100">
<i class="bi bi-pencil-square"></i> Update User
</button>

</form>

<div class="text-center mt-3">
<a href="dashboard.php">← Back to Dashboard</a>
</div>

</div>

</div>
</div>
</div>

</div>

<footer>© 2026 Chinmayi | User Management System</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>