<?php
$role = 'parent'; $title = 'Edit Child'; $active = 'my_children';
include '../includes/app_top.php';
include '../config/db.php';

$pid = (int) $_SESSION['user_id'];
$message = "";

$child_id = 0;
if (isset($_GET['child_id']))  { $child_id = (int) $_GET['child_id']; }
if (isset($_POST['child_id'])) { $child_id = (int) $_POST['child_id']; }

if (isset($_POST['update'])) {
    $child_name  = mysqli_real_escape_string($conn, $_POST['child_name']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);

    
    mysqli_query($conn, "UPDATE child SET child_name = '$child_name', gender = '$gender', blood_group = '$blood_group'
                         WHERE child_id = $child_id AND parent_id = $pid");
    $message = "Details update ho gayi";
}

$result = mysqli_query($conn, "SELECT * FROM child WHERE child_id = $child_id AND parent_id = $pid");
$child  = mysqli_fetch_assoc($result);
?>

<?php if (!$child) { ?>
  <div class="alert alert-danger">Bacha nahi mila. <a href="my_children.php">Wapas jayein</a></div>
<?php } else { ?>
<div class="row"><div class="col-lg-8">
  <div class="card-box">
    <h5 class="mb-3">Bachay ki Details</h5>

    <?php if ($message != "") { ?>
      <div class="alert alert-success"><?php echo $message; ?> <a href="my_children.php">List dekhein</a></div>
    <?php } ?>

    <form method="post" action="edit_child.php">
      <input type="hidden" name="child_id" value="<?php echo $child['child_id']; ?>">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Child Name</label>
          <input type="text" name="child_name" class="form-control" required value="<?php echo htmlspecialchars($child['child_name']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Date of Birth (badli nahi ja sakti)</label>
          <input type="text" class="form-control" value="<?php echo $child['dob']; ?>" disabled>
        </div>
        <div class="col-md-6">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select">
            <option <?php if ($child['gender'] == 'Male')   { echo "selected"; } ?>>Male</option>
            <option <?php if ($child['gender'] == 'Female') { echo "selected"; } ?>>Female</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Blood Group</label>
          <select name="blood_group" class="form-select">
            <?php
            $groups = array("A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-");
            foreach ($groups as $g) {
                $sel = "";
                if ($child['blood_group'] == $g) { $sel = "selected"; }
                echo "<option $sel>$g</option>";
            }
            ?>
          </select>
        </div>
      </div>
      <div class="mt-4 d-flex gap-2">
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="my_children.php" class="btn btn-light">Cancel</a>
      </div>
    </form>
  </div>
</div></div>
<?php } ?>

<?php include '../includes/app_bottom.php'; ?>