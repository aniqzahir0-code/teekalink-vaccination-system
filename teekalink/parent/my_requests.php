<?php
$role = 'parent'; $title = 'My Requests'; $active = 'my_requests';
include '../includes/app_top.php';
include '../config/db.php';

$parent_id = (int) $_SESSION['user_id'];

$sql = "SELECT b.*, c.child_name, v.vaccine_name, h.hospital_name
        FROM booking b
        JOIN child c    ON c.child_id    = b.child_id
        JOIN vaccine v  ON v.vaccine_id  = b.vaccine_id
        JOIN hospital h ON h.hospital_id = b.hospital_id
        WHERE b.parent_id = $parent_id
        ORDER BY b.booking_id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Meri Requests</h5>
  <a href="book_hospital.php" class="btn btn-primary"><i class="bi bi-plus"></i> New Request</a>
</div>

<div class="card-box">
  <?php if (mysqli_num_rows($result) == 0) { ?>
    <p class="text-muted mb-0">Abhi koi request nahi bheji.</p>
  <?php } else { ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>#</th><th>Bacha</th><th>Vaccine</th><th>Hospital</th>
          <th>Date &amp; Time</th><th>Request</th><th>Vaccination</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['booking_id']; ?></td>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo htmlspecialchars($row['hospital_name']); ?></td>
          <td><?php echo $row['booking_date'] . " " . $row['booking_time']; ?></td>
          <td>
            <?php
            if ($row['request_status'] == 'Approved')      { echo '<span class="badge-soft b-green">Approved</span>'; }
            elseif ($row['request_status'] == 'Rejected')  { echo '<span class="badge-soft b-red">Rejected</span>'; }
            else                                           { echo '<span class="badge-soft b-amber">Pending</span>'; }
            ?>
          </td>
          <td>
            <?php
            if ($row['vaccine_status'] == 'Vaccinated')          { echo '<span class="badge-soft b-green">Vaccinated</span>'; }
            elseif ($row['vaccine_status'] == 'Not Vaccinated')  { echo '<span class="badge-soft b-red">Not Vaccinated</span>'; }
            else                                                 { echo '<span class="badge-soft b-gray">Pending</span>'; }
            ?>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
</div>

<?php include '../includes/app_bottom.php'; ?>