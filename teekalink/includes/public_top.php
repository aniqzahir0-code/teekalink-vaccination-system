<?php /* expects: $title (string) */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?> | TeekaLink</title>
  <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav">
  <div class="container">
    <a class="brand navbar-brand" href="index.php"><i class="bi bi-bandaid-fill"></i> TeekaLink</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#features">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#how">How it works</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#roles">Portals</a></li>
      </ul>
      <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
      <a href="parent_register.php" class="btn btn-primary">Register</a>
    </div>
  </div>
</nav>
