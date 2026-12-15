<?php
$role = 'hospital'; $title = 'Appointments'; $active = 'appointments';
include '../includes/app_top.php';
include '../config/db.php';

$hospital_id = (int) $_SESSION['user_id'];   
$message = "";


if (isset($_POST['booking_id'])) {
    $booking_id = (int) $_POST['booking_id'];

    if (isset($_POST['vaccinated'])) {
        $status = "Vaccinated";
    } else {
        $status = "Not Vaccinated";
    }


    mysqli_query($conn, "UPDATE booking SET vaccine_status = '$status'
                         WHERE booking_id = $booking_id AND hospital_id = $hospital_id");
    $message = "Status update ho gaya: $status";
}


$sql = "SELECT b.*, p.full_name, c.child_name, v.vaccine_name
        FROM booking b
        JOIN parent p  ON p.parent_id  = b.parent_id
        JOIN child c   ON c.child_id   = b.child_id
        JOIN vaccine v ON v.vaccine_id = b.vaccine_id
        WHERE b.hospital_id = $hospital_id AND b.request_status = 'Approved'
        ORDER BY b.booking_date, b.booking_time";
$result = mysqli_query($conn, $sql);
?>

<?php if ($message != "") { ?>
  <div class="alert alert-success"><?php echo $message; ?></div>
<?php } ?>

<div class="card-box">
  <h5 class="mb-3">Approved Appointments</h5>

  <?php if (mysqli_num_rows($result) == 0) { ?>
    <p class="text-muted mb-0">Abhi koi approved appointment nahi hai.</p>
  <?php } else { ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>#</th><th>Bacha</th><th>Parent</th><th>Vaccine</th>
          <th>Date &amp; Time</th><th>Status</th><th>Status badlein</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['booking_id']; ?></td>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo $row['booking_date'] . " " . $row['booking_time']; ?></td>
          <td>
            <?php
            if ($row['vaccine_status'] == 'Vaccinated')         { echo '<span class="badge-soft b-green">Vaccinated</span>'; }
            elseif ($row['vaccine_status'] == 'Not Vaccinated') { echo '<span class="badge-soft b-red">Not Vaccinated</span>'; }
            else                                                { echo '<span class="badge-soft b-amber">Pending</span>'; }
            ?>
          </td>
          <td>
            <form method="post" action="appointments.php" class="d-flex gap-1">
              <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
              <button type="submit" name="vaccinated" class="btn btn-sm btn-outline-success">Vaccinated</button>
              <button type="submit" name="not_vaccinated" class="btn btn-sm btn-outline-danger">Not Vaccinated</button>
            </form>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
</div>

<?php include '../includes/app_bottom.php'; ?>