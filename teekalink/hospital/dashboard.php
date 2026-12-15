<?php
$role = 'hospital'; $title = 'Hospital Dashboard'; $active = 'dashboard';
include '../includes/app_top.php';
include '../config/db.php';

$hid = (int) $_SESSION['user_id'];

$total   = get_count($conn, "SELECT COUNT(*) FROM booking WHERE hospital_id = $hid AND request_status = 'Approved'");
$waiting = get_count($conn, "SELECT COUNT(*) FROM booking WHERE hospital_id = $hid AND request_status = 'Approved' AND vaccine_status = 'Pending'");
$done    = get_count($conn, "SELECT COUNT(*) FROM booking WHERE hospital_id = $hid AND vaccine_status = 'Vaccinated'");
$today   = get_count($conn, "SELECT COUNT(*) FROM booking WHERE hospital_id = $hid AND request_status = 'Approved' AND booking_date = CURDATE()");

$list = mysqli_query($conn, "SELECT b.*, c.child_name, p.full_name, v.vaccine_name
                             FROM booking b
                             JOIN child c   ON c.child_id   = b.child_id
                             JOIN parent p  ON p.parent_id  = b.parent_id
                             JOIN vaccine v ON v.vaccine_id = b.vaccine_id
                             WHERE b.hospital_id = $hid AND b.request_status = 'Approved'
                               AND b.vaccine_status = 'Pending'
                             ORDER BY b.booking_date, b.booking_time LIMIT 5");
?>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-indigo"><i class="bi bi-calendar-check"></i></div>
    <div><h3><?php echo $today; ?></h3><small>Aaj ki Appointments</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-amber"><i class="bi bi-hourglass-split"></i></div>
    <div><h3><?php echo $waiting; ?></h3><small>Intezar mein</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-blue"><i class="bi bi-check2-circle"></i></div>
    <div><h3><?php echo $done; ?></h3><small>Vaccinated</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-violet"><i class="bi bi-journal-check"></i></div>
    <div><h3><?php echo $total; ?></h3><small>Total Approved</small></div></div></div>
</div>

<div class="card-box">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Aane wali Appointments</h5>
    <a href="appointments.php" class="btn btn-sm btn-outline-primary">Sab dekhein</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>Date &amp; Time</th><th>Bacha</th><th>Parent</th><th>Vaccine</th></tr></thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($list)) { ?>
        <tr>
          <td><?php echo $row['booking_date'] . " " . $row['booking_time']; ?></td>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
