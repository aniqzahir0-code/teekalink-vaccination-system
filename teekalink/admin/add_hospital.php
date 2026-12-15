<?php
$role = 'admin'; $title = 'Add Hospital'; $active = 'add_hospital';
include '../includes/app_top.php';
include '../config/db.php';

$message = "";
$error   = "";

if (isset($_POST['save'])) {
    $hospital_name = mysqli_real_escape_string($conn, $_POST['hospital_name']);
    $email         = mysqli_real_escape_string($conn, $_POST['email']);
    $address       = mysqli_real_escape_string($conn, $_POST['address']);
    $location      = mysqli_real_escape_string($conn, $_POST['location']);
    $password      = $_POST['password'];

    $check = mysqli_query($conn, "SELECT hospital_id FROM hospital WHERE email = '$email'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Yeh email pehle se registered hai.";
    } else {
        $hash = mysqli_real_escape_string($conn, $password);
        mysqli_query($conn, "INSERT INTO hospital (hospital_name, address, location, email, password)
                             VALUES ('$hospital_name', '$address', '$location', '$email', '$hash')");

        // Naye hospital ke liye saari vaccines "Available" kar do
        $new_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO hospital_vaccine (hospital_id, vaccine_id, availability)
                             SELECT $new_id, vaccine_id, 'Available' FROM vaccine");

        $message = "Hospital add ho gaya";
    }
}
?>

<div class="row"><div class="col-lg-8">
  <div class="card-box">
    <h5 class="mb-3">Hospital Details</h5>

    <?php if ($message != "") { ?>
      <div class="alert alert-success"><?php echo $message; ?> <a href="hospital_list.php">List dekhein</a></div>
    <?php } ?>
    <?php if ($error != "") { ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post" action="add_hospital.php">
      <div class="row g-3">
        <div class="col-md-12">
          <label class="form-label">Hospital Name</label>
          <input type="text" name="hospital_name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-12">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control">
        </div>
        <div class="col-md-12">
          <label class="form-label">Location / City</label>
          <input type="text" name="location" class="form-control">
        </div>
      </div>
      <div class="mt-4 d-flex gap-2">
        <button type="submit" name="save" class="btn btn-primary">Save Hospital</button>
        <a href="hospital_list.php" class="btn btn-light">Cancel</a>
      </div>
    </form>
  </div>
</div></div>

<?php include '../includes/app_bottom.php'; ?>