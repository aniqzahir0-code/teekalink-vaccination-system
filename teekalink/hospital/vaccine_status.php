<?php
$role = 'hospital'; $title = 'Vaccine Status'; $active = 'vaccine_status';
include '../includes/app_top.php';
include '../config/db.php';

$hospital_id = (int) $_SESSION['user_id'];
$message = "";


if (isset($_POST['vaccine_id'])) {
    $vaccine_id = (int) $_POST['vaccine_id'];

    if (isset($_POST['make_available'])) { $new_status = "Available"; }
    else                                 { $new_status = "Unavailable"; }

    
    mysqli_query($conn, "DELETE FROM hospital_vaccine WHERE hospital_id = $hospital_id AND vaccine_id = $vaccine_id");
    mysqli_query($conn, "INSERT INTO hospital_vaccine (hospital_id, vaccine_id, availability)
                         VALUES ($hospital_id, $vaccine_id, '$new_status')");
    $message = "Vaccine ka status update ho gaya: $new_status";
}

$result = mysqli_query($conn, "SELECT v.*, hv.availability
                               FROM vaccine v
                               LEFT JOIN hospital_vaccine hv
                                 ON hv.vaccine_id = v.vaccine_id AND hv.hospital_id = $hospital_id
                               ORDER BY v.vaccine_id");
?>

<?php if ($message != "") { ?><div class="alert alert-success"><?php echo $message; ?></div><?php } ?>

<div class="card-box">
  <h5 class="mb-3">Hamare Hospital mein Vaccines</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>Vaccine</th><th>Detail</th><th>Status</th><th>Badlein</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><strong><?php echo htmlspecialchars($row['vaccine_name']); ?></strong></td>
          <td><?php echo htmlspecialchars($row['description']); ?></td>
          <td>
            <?php if ($row['availability'] == 'Available') { ?>
              <span class="badge-soft b-green">Available</span>
            <?php } else { ?>
              <span class="badge-soft b-red">Unavailable</span>
            <?php } ?>
          </td>
          <td>
            <form method="post" action="vaccine_status.php">
              <input type="hidden" name="vaccine_id" value="<?php echo $row['vaccine_id']; ?>">
              <?php if ($row['availability'] == 'Available') { ?>
                <button type="submit" name="make_unavailable" class="btn btn-sm btn-outline-danger">Unavailable karein</button>
              <?php } else { ?>
                <button type="submit" name="make_available" class="btn btn-sm btn-outline-success">Available karein</button>
              <?php } ?>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
