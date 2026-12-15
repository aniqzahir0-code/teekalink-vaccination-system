<?php
session_start();
include 'config/db.php';

$error = "";


if (isset($_POST['login'])) {

    $role     = $_POST['role'];     
    $login_id = mysqli_real_escape_string($conn, $_POST['login_id']);
    $password = $_POST['password'];

  
    if ($role == "admin") {
        $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$login_id'");
    } elseif ($role == "parent") {
        $result = mysqli_query($conn, "SELECT * FROM parent WHERE email = '$login_id'");
    } else {
        $result = mysqli_query($conn, "SELECT * FROM hospital WHERE email = '$login_id'");
    }

  
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

      
        if (password_verify($password, $row['password']) || $password == $row['password']) {

          
            $_SESSION['role'] = $role;

            if ($role == "admin") {
                $_SESSION['user_id']   = $row['admin_id'];
                $_SESSION['user_name'] = $row['username'];
            } elseif ($role == "parent") {
                $_SESSION['user_id']   = $row['parent_id'];
                $_SESSION['user_name'] = $row['full_name'];
            } else {
                $_SESSION['user_id']   = $row['hospital_id'];
                $_SESSION['user_name'] = $row['hospital_name'];
            }

        
            header("Location: $role/dashboard.php");
            exit;
        }
    }

    $error = "Email/username ya password galat hai.";
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:460px">
  <div class="card-box">
    <h3 class="fw-bold mb-3">Login</h3>

    <?php if ($error != "") { ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post" action="login.php">
      <label class="form-label">Main kaun hoon?</label>
      <select name="role" class="form-select mb-3">
        <option value="parent">Parent</option>
        <option value="hospital">Hospital</option>
        <option value="admin">Admin</option>
      </select>

      <label class="form-label">Email (Admin ke liye username)</label>
      <input type="text" name="login_id" class="form-control mb-3" required>

      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control mb-3" required>

      <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="text-center mt-3 mb-0">
      Naya account? <a href="parent_register.php">Parent</a> | <a href="hospital_register.php">Hospital</a>
    </p>
  </div>
</div>
</body>
</html>