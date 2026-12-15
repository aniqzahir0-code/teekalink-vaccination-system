<?php
$role = 'admin'; $title = 'Booking Details'; $active = 'bookings';
include '../includes/app_top.php';
include '../config/db.php';

$sql = "SELECT b.*, p.full_name, c.child_name, v.vaccine_name, h.hospital_name
        FROM booking b
        JOIN parent p   ON p.parent_id   = b.parent_id
        JOIN child c    ON c.child_id    = b.child_id
        JOIN vaccine v  ON v.vaccine_id  = b.vaccine_id
        JOIN hospital h ON h.hospital_id = b.hospital_id
        ORDER BY b.booking_id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card-box">
  <h5 class="mb-3">Saari Bookings</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>ID</th><th>Parent</th><th>Bacha</th><th>Vaccine</th><th>Hospital</th>
            <th>Date &amp; Time</th><th>Request</th><th>Vaccination</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td>#<?php echo $row['booking_id']; ?></td>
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
            <?php
            if ($row['vaccine_status'] == 'Vaccinated')         { echo '<span class="badge-soft b-green">Vaccinated</span>'; }
            elseif ($row['vaccine_status'] == 'Not Vaccinated') { echo '<span class="badge-soft b-red">Not Vaccinated</span>'; }
            else                                                { echo '<span class="badge-soft b-gray">Pending</span>'; }
            ?>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
