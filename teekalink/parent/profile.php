<?php
$role = 'parent'; $title = 'My Profile'; $active = 'profile';
include '../includes/app_top.php';
include '../config/db.php';

$pid = (int) $_SESSION['user_id'];
$message = "";

if (isset($_POST['save'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone     = mysqli_real_escape_string($conn, $_POST['phone']);
    $address   = mysqli_real_escape_string($conn, $_POST['address']);

    mysqli_query($conn, "UPDATE parent SET full_name = '$full_name', phone = '$phone', address = '$address'
                         WHERE parent_id = $pid");


    if ($_POST['password'] != "") {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE parent SET password = '$hash' WHERE parent_id = $pid");
    }

    $_SESSION['user_name'] = $_POST['full_name'];
    $message = "Profile update ho gaye (upar ka naam agle page par badlega)";
}

$result = mysqli_query($conn, "SELECT * FROM parent WHERE parent_id = $pid");
$me = mysqli_fetch_assoc($result);
?>

<div class="row"><div class="col-lg-8">
  <div class="card-box">
    <h5 class="mb-3">Meri Profile</h5>

    <?php if ($message != "") { ?><div class="alert alert-success"><?php echo $message; ?></div><?php } ?>

    <form method="post" action="profile.php">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($me['full_name']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" maxlength="15" class="form-control" value="<?php echo htmlspecialchars($me['phone']); ?>">
        </div>
        <div class="col-md-12">
          <label class="form-label">Email (badla nahi ja sakta)</label>
          <input type="email" class="form-control" value="<?php echo htmlspecialchars($me['email']); ?>" disabled>
        </div>
        <div class="col-md-12">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($me['address']); ?>">
        </div>
        <div class="col-md-12">
          <label class="form-label">Naya Password (badalna ho tabhi likhein)</label>
          <input type="password" name="password" class="form-control">
        </div>
      </div>
      <button type="submit" name="save" class="btn btn-primary mt-4">Save Changes</button>
    </form>
  </div>
</div></div>

<?php include '../includes/app_bottom.php'; ?>
