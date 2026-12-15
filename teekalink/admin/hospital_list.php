<?php
$role = 'admin'; $title = 'Hospital List'; $active = 'hospital_list';
include '../includes/app_top.php';
include '../config/db.php';

$message = "";
$error   = "";


if (isset($_POST['delete'])) {
    $id = (int) $_POST['hospital_id'];

    
    $check = mysqli_query($conn, "SELECT booking_id FROM booking WHERE hospital_id = $id");

    if (mysqli_num_rows($check) > 0) {
        $error = "Is hospital ki bookings maujood hain, isliye delete nahi ho sakta.";
    } else {
        mysqli_query($conn, "DELETE FROM hospital_vaccine WHERE hospital_id = $id");
        mysqli_query($conn, "DELETE FROM hospital WHERE hospital_id = $id");
        $message = "Hospital delete ho gaya.";
    }
}

$result = mysqli_query($conn, "SELECT * FROM hospital ORDER BY hospital_id DESC");
?>

<?php if ($message != "") { ?><div class="alert alert-success"><?php echo $message; ?></div><?php } ?>
<?php if ($error != "")   { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Saare Hospitals</h5>
  <a href="add_hospital.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Hospital</a>
</div>

<div class="card-box">
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>#</th><th>Hospital</th><th>Location</th><th>Address</th><th>Email</th><th>Actions</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['hospital_id']; ?></td>
          <td><strong><?php echo htmlspecialchars($row['hospital_name']); ?></strong></td>
          <td><?php echo htmlspecialchars($row['location']); ?></td>
          <td><?php echo htmlspecialchars($row['address']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td class="d-flex gap-1">
            <a href="edit_hospital.php?hospital_id=<?php echo $row['hospital_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
            <form method="post" action="hospital_list.php" onsubmit="return confirm('Kya aap waqai delete karna chahte hain?');">
              <input type="hidden" name="hospital_id" value="<?php echo $row['hospital_id']; ?>">
              <button type="submit" name="delete" class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
