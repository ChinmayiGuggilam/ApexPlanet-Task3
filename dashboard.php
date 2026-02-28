<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar fixed-top navbar-expand-lg">
<div class="container">
<a class="navbar-brand text-white">Dashboard</a>
<a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</div>
</nav>

<div class="main-content container mt-5">
<h3 class="mb-3">User Management</h3>

<a href="add_user.php" class="btn btn-custom mb-3">Add User</a>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td>
<a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>

<footer>© 2026 Chinmayi</footer>
</body>
</html>