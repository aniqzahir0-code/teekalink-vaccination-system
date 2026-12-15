<?php
$role = 'admin'; $title = 'Vaccination Reports'; $active = 'reports';
include '../includes/app_top.php';
include '../config/db.php';


$from = "";
$to   = "";
if (isset($_GET['from'])) { $from = mysqli_real_escape_string($conn, $_GET['from']); }
if (isset($_GET['to']))   { $to   = mysqli_real_escape_string($conn, $_GET['to']); }

$where = "1 = 1";
if ($from != "") { $where = $where . " AND b.booking_date >= '$from'"; }
if ($to != "")   { $where = $where . " AND b.booking_date <= '$to'"; }

$vaccinated     = get_count($conn, "SELECT COUNT(*) FROM booking b WHERE $where AND b.vaccine_status = 'Vaccinated'");
$not_vaccinated = get_count($conn, "SELECT COUNT(*) FROM booking b WHERE $where AND b.vaccine_status = 'Not Vaccinated'");
$pending        = get_count($conn, "SELECT COUNT(*) FROM booking b WHERE $where AND b.vaccine_status = 'Pending'");

$sql = "SELECT b.*, c.child_name, p.full_name, v.vaccine_name, h.hospital_name
        FROM booking b
        JOIN child c    ON c.child_id    = b.child_id
        JOIN parent p   ON p.parent_id   = b.parent_id
        JOIN vaccine v  ON v.vaccine_id  = b.vaccine_id
        JOIN hospital h ON h.hospital_id = b.hospital_id
        WHERE $where
        ORDER BY b.booking_date DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card-box mb-4 no-print">
  <form method="get" action="reports.php" class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label">Se (From)</label>
      <input type="date" name="from" class="form-control" value="<?php echo $from; ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Tak (To)</label>
      <input type="date" name="to" class="form-control" value="<?php echo $to; ?>">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary flex-fill">Report banayein</button>
      <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i></button>
    </div>
  </form>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="stat"><div class="ico ico-indigo"><i class="bi bi-check2-circle"></i></div>
    <div><h3><?php echo $vaccinated; ?></h3><small>Vaccinated</small></div></div></div>
  <div class="col-md-4"><div class="stat"><div class="ico ico-amber"><i class="bi bi-hourglass-split"></i></div>
    <div><h3><?php echo $pending; ?></h3><small>Pending</small></div></div></div>
  <div class="col-md-4"><div class="stat"><div class="ico ico-rose"><i class="bi bi-x-circle"></i></div>
    <div><h3><?php echo $not_vaccinated; ?></h3><small>Not Vaccinated</small></div></div></div>
</div>

<div class="card-box">
  <h5 class="mb-3">Date-wise Report</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>Date</th><th>Bacha</th><th>Parent</th><th>Vaccine</th><th>Hospital</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['booking_date']; ?></td>
          <td><?php echo htmlspecialchars($row['child_name']); ?></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo htmlspecialchars($row['hospital_name']); ?></td>
          <td><?php echo $row['vaccine_status']; ?></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>