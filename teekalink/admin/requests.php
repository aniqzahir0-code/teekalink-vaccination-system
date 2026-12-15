<?php
$role = 'admin'; $title = 'Parent Requests'; $active = 'requests';
include '../includes/app_top.php';
include '../config/db.php';

$message = "";


if (isset($_POST['booking_id'])) {
    $booking_id = (int) $_POST['booking_id'];

    if (isset($_POST['approve'])) {
        mysqli_query($conn, "UPDATE booking SET request_status = 'Approved' WHERE booking_id = $booking_id");
        $message = "Request approve ho gayi ✅";
    }
    if (isset($_POST['reject'])) {
        mysqli_query($conn, "UPDATE booking SET request_status = 'Rejected' WHERE booking_id = $booking_id");
        $message = "Request reject ho gayi.";
    }
}


$sql = "SELECT b.*, p.full_name, c.child_name, v.vaccine_name, h.hospital_name
        FROM booking b
        JOIN parent p   ON p.parent_id   = b.parent_id
        JOIN child c    ON c.child_id    = b.child_id
        JOIN vaccine v  ON v.vaccine_id  = b.vaccine_id
        JOIN hospital h ON h.hospital_id = b.hospital_id
        ORDER BY b.booking_id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php if ($message != "") { ?>
  <div class="alert alert-success"><?php echo $message; ?></div>
<?php } ?>

<div class="card-box">
  <h5 class="mb-3">Appointment Requests</h5>

  <?php if (mysqli_num_rows($result) == 0) { ?>
    <p class="text-muted mb-0">Abhi koi request nahi aayi.</p>
  <?php } else { ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>#</th><th>Parent</th><th>Bacha</th><th>Vaccine</th><th>Hospital</th>
          <th>Date &amp; Time</th><th>Status</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['booking_id']; ?></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo htmlspecialchars($row['hospital_name']); ?></td>
          <td><?php echo $row['booking_date'] . " " . $row['booking_time']; ?></td>
          <td>
            <?php
            if ($row['request_status'] == 'Approved')     { echo '<span class="badge-soft b-green">Approved</span>'; }
            elseif ($row['request_status'] == 'Rejected') { echo '<span class="badge-soft b-red">Rejected</span>'; }
            else                                          { echo '<span class="badge-soft b-amber">Pending</span>'; }
            ?>
          </td>
          <td>
            <?php if ($row['request_status'] == 'Pending') { ?>
              <form method="post" action="requests.php" class="d-flex gap-1">
                <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                <button type="submit" name="approve" class="btn btn-sm btn-success">Approve</button>
                <button type="submit" name="reject" class="btn btn-sm btn-danger">Reject</button>
              </form>
            <?php } else { ?>
              <span class="text-muted small">Done</span>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
</div>

<?php include '../includes/app_bottom.php'; ?>
