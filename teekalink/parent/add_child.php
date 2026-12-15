<?php
$role = 'parent'; $title = 'Add Child'; $active = 'add_child';
include '../includes/app_top.php';
include '../config/db.php';


function age_to_days($age) {
    $age = strtolower(trim($age));
    if ($age == "birth") {
        return 0;
    }
    $number = (int) $age;                           
    if (strpos($age, "week") !== false)  { return $number * 7; }
    if (strpos($age, "month") !== false) { return $number * 30; }
    if (strpos($age, "year") !== false)  { return $number * 365; }
    return 0;
}

$message = "";

if (isset($_POST['save'])) {

    $parent_id   = (int) $_SESSION['user_id'];
    $child_name  = mysqli_real_escape_string($conn, $_POST['child_name']);
    $dob         = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);

    
    $sql = "INSERT INTO child (parent_id, child_name, dob, gender, blood_group)
            VALUES ($parent_id, '$child_name', '$dob', '$gender', '$blood_group')";
    mysqli_query($conn, $sql);

    
    $child_id = mysqli_insert_id($conn);

    
    $vaccines = mysqli_query($conn, "SELECT * FROM vaccine");

    while ($v = mysqli_fetch_assoc($vaccines)) {
        $days     = age_to_days($v['recommended_age']);
        $due_date = date('Y-m-d', strtotime($dob . " + $days days"));
        $vaccine_id = (int) $v['vaccine_id'];

        mysqli_query($conn, "INSERT INTO vaccination_schedule (child_id, vaccine_id, due_date)
                             VALUES ($child_id, $vaccine_id, '$due_date')");
    }

    $message = "Bacha add ho gaya aur vaccination schedule ban gaya";
}
?>

<div class="row"><div class="col-lg-8">
  <div class="card-box">
    <h5 class="mb-3">Child Details</h5>

    <?php if ($message != "") { ?>
      <div class="alert alert-success">
        <?php echo $message; ?> <a href="my_children.php">Bachon ki list dekhein</a>
      </div>
    <?php } ?>

    <form method="post" action="add_child.php">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Child Name</label>
          <input type="text" name="child_name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Date of Birth</label>
          <input type="date" name="dob" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select">
            <option>Male</option>
            <option>Female</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Blood Group</label>
          <select name="blood_group" class="form-select">
            <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
          </select>
        </div>
      </div>
      <div class="mt-4 d-flex gap-2">
        <button type="submit" name="save" class="btn btn-primary">Save Child</button>
        <a href="my_children.php" class="btn btn-light">Cancel</a>
      </div>
    </form>
  </div>
</div></div>

<?php include '../includes/app_bottom.php'; ?>