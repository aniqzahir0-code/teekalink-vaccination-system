<?php
include 'config/db.php';

$error = "";

if (isset($_POST['register'])) {

    
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm'];

    if ($password != $confirm) {
        $error = "Dono password barabar nahi hain.";
    } else {
        
        $check = mysqli_query($conn, "SELECT * FROM parent WHERE email = '$email'");

        if (mysqli_num_rows($check) > 0) {
            $error = "Yeh email pehle se registered hai.";
        } else {
            
            $hash = password_hash($password, PASSWORD_DEFAULT);

        
            $sql = "INSERT INTO parent (full_name, email, password, phone, address)
                    VALUES ('$full_name', '$email', '$hash', '$phone', '$address')";
            mysqli_query($conn, $sql);

            
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Parent Register</title>
  <link href="assets/vendor/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:520px">
  <div class="card-box">
    <h3 class="fw-bold mb-3">Parent Registration</h3>

    <?php if ($error != "") { ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post" action="parent_register.php">
      <label class="form-label">Full Name</label>
      <input type="text" name="full_name" class="form-control mb-3" required>

      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control mb-3">

      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control mb-3" required>

      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control mb-3">

      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control mb-3" required>

      <label class="form-label">Confirm Password</label>
      <input type="password" name="confirm" class="form-control mb-3" required>

      <button type="submit" name="register" class="btn btn-primary w-100">Create Account</button>
    </form>

    <p class="text-center mt-3 mb-0">Pehle se account hai? <a href="login.php">Login</a></p>
  </div>
</div>
</body>
</html>