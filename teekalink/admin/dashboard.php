<?php
$role = 'admin'; $title = 'Admin Dashboard'; $active = 'dashboard';
include '../includes/app_top.php';
include '../config/db.php';

$total_children = get_count($conn, "SELECT COUNT(*) FROM child");
$total_hospitals = get_count($conn, "SELECT COUNT(*) FROM hospital");
$pending = get_count($conn, "SELECT COUNT(*) FROM booking WHERE request_status = 'Pending'");
$vaccinated = get_count($conn, "SELECT COUNT(*) FROM booking WHERE vaccine_status = 'Vaccinated'");

$recent = mysqli_query($conn, "SELECT b.*, p.full_name, c.child_name, h.hospital_name
                               FROM booking b
                               JOIN parent p   ON p.parent_id   = b.parent_id
                               JOIN child c    ON c.child_id    = b.child_id
                               JOIN hospital h ON h.hospital_id = b.hospital_id
                               ORDER BY b.booking_id DESC LIMIT 5");
?>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-indigo"><i class="bi bi-people"></i></div>
    <div><h3><?php echo $total_children; ?></h3><small>Total Children</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-blue"><i class="bi bi-hospital"></i></div>
    <div><h3><?php echo $total_hospitals; ?></h3><small>Hospitals</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-amber"><i class="bi bi-inbox"></i></div>
    <div><h3><?php echo $pending; ?></h3><small>Pending Requests</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-violet"><i class="bi bi-check2-circle"></i></div>
    <div><h3><?php echo $vaccinated; ?></h3><small>Vaccinated</small></div></div></div>
</div>

<div class="card-box">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Recent Requests</h5>
    <a href="requests.php" class="btn btn-sm btn-outline-primary">Sab dekhein</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead><tr><th>Parent</th><th>Bacha</th><th>Hospital</th><th>Date</th><th>Status</th></tr></thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($recent)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['hospital_name']); ?></td>
          <td><?php echo $row['booking_date']; ?></td>
          <td><?php echo $row['request_status']; ?></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
