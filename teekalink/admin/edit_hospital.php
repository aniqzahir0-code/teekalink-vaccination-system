<?php
$role = 'admin'; $title = 'Update Hospital'; $active = 'hospital_list';
include '../includes/app_top.php';
include '../config/db.php';

$message = "";


$id = 0;
if (isset($_GET['hospital_id']))  { $id = (int) $_GET['hospital_id']; }
if (isset($_POST['hospital_id'])) { $id = (int) $_POST['hospital_id']; }


if (isset($_POST['update'])) {
    $hospital_name = mysqli_real_escape_string($conn, $_POST['hospital_name']);
    $email         = mysqli_real_escape_string($conn, $_POST['email']);
    $address       = mysqli_real_escape_string($conn, $_POST['address']);
    $location      = mysqli_real_escape_string($conn, $_POST['location']);

    mysqli_query($conn, "UPDATE hospital SET hospital_name = '$hospital_name', email = '$email',
                         address = '$address', location = '$location' WHERE hospital_id = $id");

    
    if ($_POST['password'] != "") {
        $hash = mysqli_real_escape_string($conn, $_POST['password']);
        mysqli_query($conn, "UPDATE hospital SET password = '$hash' WHERE hospital_id = $id");
    }
    $message = "Hospital update ho gaya";
}

$result   = mysqli_query($conn, "SELECT * FROM hospital WHERE hospital_id = $id");
$hospital = mysqli_fetch_assoc($result);
?>

<?php if (!$hospital) { ?>
  <div class="alert alert-danger">Hospital nahi mila. <a href="hospital_list.php">List par wapas jayein</a></div>
<?php } else { ?>
<div class="row"><div class="col-lg-8">
  <div class="card-box">
    <h5 class="mb-3">Edit Hospital</h5>

    <?php if ($message != "") { ?>
      <div class="alert alert-success"><?php echo $message; ?> <a href="hospital_list.php">List dekhein</a></div>
    <?php } ?>

    <form method="post" action="edit_hospital.php">
      <input type="hidden" name="hospital_id" value="<?php echo $hospital['hospital_id']; ?>">
      <div class="row g-3">
        <div class="col-md-12">
          <label class="form-label">Hospital Name</label>
          <input type="text" name="hospital_name" class="form-control" required
                 value="<?php echo htmlspecialchars($hospital['hospital_name']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required
                 value="<?php echo htmlspecialchars($hospital['email']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Naya Password (badalna ho tabhi likhein)</label>
          <input type="password" name="password" class="form-control">
        </div>
        <div class="col-md-12">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control"
                 value="<?php echo htmlspecialchars($hospital['address']); ?>">
        </div>
        <div class="col-md-12">
          <label class="form-label">Location / City</label>
          <input type="text" name="location" class="form-control"
                 value="<?php echo htmlspecialchars($hospital['location']); ?>">
        </div>
      </div>
      <div class="mt-4 d-flex gap-2">
        <button type="submit" name="update" class="btn btn-primary">Update Hospital</button>
        <a href="hospital_list.php" class="btn btn-light">Cancel</a>
      </div>
    </form>
  </div>
</div></div>
<?php } ?>

<?php include '../includes/app_bottom.php'; ?>
