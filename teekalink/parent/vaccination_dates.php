<?php
$role = 'parent'; $title = 'Vaccination Dates'; $active = 'vaccination_dates';
include '../includes/app_top.php';
include '../config/db.php';

$pid   = (int) $_SESSION['user_id'];
$today = date('Y-m-d');

$cid = 0;
if (isset($_GET['child_id'])) { $cid = (int) $_GET['child_id']; }

$children = mysqli_query($conn, "SELECT * FROM child WHERE parent_id = $pid");

$where = "c.parent_id = $pid";
if ($cid > 0) { $where = $where . " AND c.child_id = $cid"; }

$sql = "SELECT c.child_name, c.child_id, v.vaccine_id, v.vaccine_name, vs.due_date,
               (SELECT COUNT(*) FROM booking b
                 WHERE b.child_id = vs.child_id AND b.vaccine_id = vs.vaccine_id
                 AND b.vaccine_status = 'Vaccinated') AS done
        FROM vaccination_schedule vs
        JOIN child c   ON c.child_id   = vs.child_id
        JOIN vaccine v ON v.vaccine_id = vs.vaccine_id
        WHERE $where
        ORDER BY c.child_name, vs.due_date";
$result = mysqli_query($conn, $sql);
?>

<div class="card-box">
  <form method="get" action="vaccination_dates.php" class="mb-3" style="max-width:300px">
    <select name="child_id" class="form-select" onchange="this.form.submit()">
      <option value="0">Saare bachay</option>
      <?php while ($c = mysqli_fetch_assoc($children)) { ?>
        <option value="<?php echo $c['child_id']; ?>" <?php if ($c['child_id'] == $cid) { echo "selected"; } ?>>
          <?php echo htmlspecialchars($c['child_name']); ?>
        </option>
      <?php } ?>
    </select>
  </form>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>Bacha</th><th>Vaccine</th><th>Due Date</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><strong><?php echo htmlspecialchars($row['child_name']); ?></strong></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo $row['due_date']; ?></td>
          <td>
            <?php if ($row['done'] > 0) { ?>
              <span class="badge-soft b-green">Vaccinated</span>
            <?php } elseif ($row['due_date'] < $today) { ?>
              <span class="badge-soft b-red">Overdue</span>
            <?php } else { ?>
              <span class="badge-soft b-blue">Upcoming</span>
            <?php } ?>
          </td>
          <td>
            <?php if ($row['done'] == 0) { ?>
              <a href="book_hospital.php?child_id=<?php echo $row['child_id']; ?>&vaccine_id=<?php echo $row['vaccine_id']; ?>"
                 class="btn btn-sm btn-outline-primary">Book</a>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
