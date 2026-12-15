<?php
$role = 'parent'; $title = 'Vaccination Report'; $active = 'vaccination_report';
include '../includes/app_top.php';
include '../config/db.php';

$pid = (int) $_SESSION['user_id'];

$cid = 0;
if (isset($_GET['child_id'])) { $cid = (int) $_GET['child_id']; }

$children = mysqli_query($conn, "SELECT * FROM child WHERE parent_id = $pid");

$where = "b.parent_id = $pid AND b.vaccine_status = 'Vaccinated'";
if ($cid > 0) { $where = $where . " AND b.child_id = $cid"; }

$sql = "SELECT b.*, c.child_name, v.vaccine_name, h.hospital_name
        FROM booking b
        JOIN child c    ON c.child_id    = b.child_id
        JOIN vaccine v  ON v.vaccine_id  = b.vaccine_id
        JOIN hospital h ON h.hospital_id = b.hospital_id
        WHERE $where
        ORDER BY b.booking_date DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card-box">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 no-print">
    <form method="get" action="vaccination_report.php" class="d-flex gap-2">
      <select name="child_id" class="form-select" onchange="this.form.submit()">
        <option value="0">Saare bachay</option>
        <?php while ($c = mysqli_fetch_assoc($children)) { ?>
          <option value="<?php echo $c['child_id']; ?>" <?php if ($c['child_id'] == $cid) { echo "selected"; } ?>>
            <?php echo htmlspecialchars($c['child_name']); ?>
          </option>
        <?php } ?>
      </select>
    </form>
    <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
  </div>

  <h5 class="mb-3">Lag chuki Vaccinations</h5>

  <?php if (mysqli_num_rows($result) == 0) { ?>
    <p class="text-muted mb-0">Abhi koi vaccination mukammal nahi hui.</p>
  <?php } else { ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>Bacha</th><th>Vaccine</th><th>Date</th><th>Hospital</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo $row['booking_date']; ?></td>
          <td><?php echo htmlspecialchars($row['hospital_name']); ?></td>
          <td><span class="badge-soft b-green">Vaccinated</span></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
</div>

<?php include '../includes/app_bottom.php'; ?>
