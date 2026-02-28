<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management System - Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand text-white fw-bold" href="#">Chinmayi</a>

<button class="navbar-toggler bg-white" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link text-white" href="#features">Features</a>
</li>

<?php if(isset($_SESSION['user_id'])){ ?>
<li class="nav-item">
<a class="nav-link text-white" href="dashboard.php">Dashboard</a>
</li>
<li class="nav-item">
<a class="nav-link text-white" href="logout.php">Logout</a>
</li>
<?php } else { ?>
<li class="nav-item">
<a class="nav-link text-white" href="login.php">Login</a>
</li>
<li class="nav-item">
<a class="nav-link text-white" href="register.php">Register</a>
</li>
<?php } ?>

</ul>
</div>
</div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- HERO SECTION -->
<section class="text-center py-5 mt-5">
<div class="container">
<h1 class="fw-bold display-5">User Management System</h1>


<?php if(!isset($_SESSION['user_id'])){ ?>
<a href="register.php" class="btn btn-custom mt-3">Get Started</a>
<?php } ?>
</div>
</section>

<!-- FEATURES -->
<section id="features" class="container py-5">
<h2 class="text-center mb-4">Project Features</h2>

<div class="row g-4">

<div class="col-12 col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-person-plus fs-1 text-primary"></i>
<h5 class="mt-3">User Registration</h5>
<p>Secure registration with hashed passwords.</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-shield-lock fs-1 text-primary"></i>
<h5 class="mt-3">Authentication</h5>
<p>Login system using sessions and password_verify().</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-database fs-1 text-primary"></i>
<h5 class="mt-3">CRUD Operations</h5>
<p>Add, Update, Delete users with prepared statements.</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-person-badge fs-1 text-primary"></i>
<h5 class="mt-3">Role-Based Access</h5>
<p>Admin & User role management.</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-upload fs-1 text-primary"></i>
<h5 class="mt-3">Profile Management</h5>
<p>Profile picture upload & edit profile page.</p>
</div>
</div>

<div class="col-12 col-md-4">
<div class="card p-4 text-center">
<i class="bi bi-shield-check fs-1 text-primary"></i>
<h5 class="mt-3">Security</h5>
<p>SQL Injection prevention using prepared statements.</p>
</div>
</div>

</div>
</section>

<!-- ABOUT SECTION -->
<section class="container py-5 text-center">
<h2>About This Project</h2>
<p class="mt-3">
This project  integrates frontend design with backend functionality including
database integration, authentication system, CRUD operations,
and secure data handling.
</p>
</section>

</div>

<!-- FOOTER -->
<footer>
© 2026 Chinmayi 
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>