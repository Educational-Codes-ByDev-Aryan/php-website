<?php 
session_start(); 
error_reporting(0); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>DL_AGE_CHECKER</title>
  <meta content="Driver's License Age Verification System" name="description">
  <meta content="age verification, driver's license, compliance, identity" name="keywords">

  <!-- Favicons -->
  <link href="https://as2.ftcdn.net/v2/jpg/05/13/41/79/1000_F_513417977_gAVtfGelVnp6dvzkGE96NwZHnKcT6QpJ.jpg" rel="icon">
  <link href="assets_new/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets_new/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets_new/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets_new/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets_new/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets_new/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets_new/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets_new/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets_new/css/style.css" rel="stylesheet">

  <!-- jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>

<body>

<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">
  <div class="d-flex align-items-center justify-content-between">
    <a href="dashboard.php" class="logo d-flex align-items-center">
      <img src="" alt="">
      <span class="d-none d-lg-block">DL_AGE_CHECKER</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>

  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">
      <li class="nav-item dropdown pe-3">
        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          <img src="<?= $_SESSION['role_id'] == 0 
            ? 'https://th.bing.com/th/id/OIP.n0waXJvNzJqj3wmDBfS1ZwHaHa?w=185&h=185&c=7&r=0&o=5&dpr=1.3&pid=1.7'
            : 'assets_new/img/profile.webp'; ?>" 
            alt="Profile" class="rounded-circle">
          <span class="d-none d-md-block dropdown-toggle ps-2"><?= $_SESSION['role_id'] == 0 ? 'Admin' : 'User'; ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
          <li class="dropdown-header">
            <h6><?= $_SESSION['role_id'] == 0 ? 'Admin' : 'User'; ?></h6>
            <span><?= $_SESSION['role_id'] == 0 ? 'System Manager' : 'Verified User'; ?></span>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item d-flex align-items-center" href="users-profile.php">
              <i class="bi bi-person"></i>
              <span>My Profile</span>
            </a>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item d-flex align-items-center" href="logout.php">
              <i class="bi bi-box-arrow-right"></i>
              <span>Sign Out</span>
            </a>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
</header>
<!-- End Header -->

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <!-- Dashboard (common) -->
    <li class="nav-item">
      <a class="nav-link" href="dashboard.php">
        <i class="bi bi-grid"></i><span>Dashboard</span>
      </a>
    </li>

    <?php if ($_SESSION['role_id'] == 0): ?>
      <!-- Admin Sidebar -->
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#verify-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-shield-check"></i><span>Verify Data</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="verify-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="edit_navbar.php"><i class="bi bi-circle"></i><span>Manage Editing Navbar</span></a></li>
          <li><a href="new_files/view_users.php"><i class="bi bi-circle"></i><span>View Users</span></a></li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=task2&table=applyform">
          <i class="bi bi-people"></i><span>Manage Users</span>
        </a>
      </li>
    <?php endif; ?>

    <?php if ($_SESSION['role_id'] == 1): ?>
      <!-- User Sidebar -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="submit_verification.php">
          <i class="bi bi-upload"></i><span>Submit DL for Age Check</span>
        </a>
      </li>
    <?php endif; ?>

  </ul>
</aside>
<!-- End Sidebar -->

