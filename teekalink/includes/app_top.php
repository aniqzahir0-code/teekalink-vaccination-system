<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != $role) {
    header("Location: ../login.php");
    exit;
}
$menus = [
  'admin' => [
    ['dashboard','Dashboard','bi-speedometer2'],
    ['all_children','All Children','bi-people'],
    ['vaccination_dates','Vaccination Dates','bi-calendar-event'],
    ['vaccine_list','Vaccine List','bi-capsule'],
    ['requests','Parent Requests','bi-inbox'],
    ['add_hospital','Add Hospital','bi-plus-square'],
    ['hospital_list','Hospital List','bi-hospital'],
    ['bookings','Booking Details','bi-journal-check'],
    ['reports','Reports','bi-bar-chart-line'],
  ],
  'parent' => [
    ['dashboard','Dashboard','bi-speedometer2'],
    ['add_child','Add Child','bi-person-plus'],
    ['my_children','My Children','bi-emoji-smile'],
    ['vaccination_dates','Vaccination Dates','bi-calendar-event'],
    ['book_hospital','Book Hospital','bi-hospital'],
    ['my_requests','My Requests','bi-send-check'],
    ['vaccination_report','Vaccination Report','bi-file-earmark-medical'],
    ['profile','My Profile','bi-person-circle'],
  ],
  'hospital' => [
    ['dashboard','Dashboard','bi-speedometer2'],
    ['appointments','Appointments','bi-calendar-check'],
    ['vaccine_status','Vaccine Status','bi-capsule-pill'],
  ],
];
$names = ['admin'=>['Admin','A'],'parent'=>['Ayesha Khan','AK'],'hospital'=>['City Care Hospital','CC']];
$names[$role] = [$_SESSION['user_name'], strtoupper(substr($_SESSION['user_name'], 0, 2))];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?> | TeekaLink <?= ucfirst($role) ?></title>
  <link href="../assets/vendor/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="../index.php"><i class="bi bi-bandaid-fill"></i> TeekaLink</a>
    <div class="role-tag"><?= $role ?> panel</div>
    <nav>
      <?php foreach ($menus[$role] as $m): ?>
        <a href="<?= $m[0] ?>.php" class="<?= $active === $m[0] ? 'active' : '' ?>"><i class="bi <?= $m[2] ?>"></i> <?= $m[1] ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="logout"><a href="../logout.php" class="btn btn-outline-light w-100"><i class="bi bi-box-arrow-left"></i> Logout</a></div>
  </aside>
  <div class="main">
    <header class="topbar">
      <div class="d-flex align-items-center gap-2">
        <button class="menu-btn" id="menuBtn"><i class="bi bi-list"></i></button>
        <h1><?= $title ?></h1>
      </div>
      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-bell fs-5 text-secondary"></i>
        <div class="text-end d-none d-sm-block lh-sm"><strong><?= $names[$role][0] ?></strong><br><small class="text-muted text-capitalize"><?= $role ?></small></div>
        <div class="avatar"><?= $names[$role][1] ?></div>
      </div>
    </header>
    <main class="content">
