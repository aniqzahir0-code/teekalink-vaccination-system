<?php
$role = 'admin'; $title = 'Vaccination Dates'; $active = 'vaccination_dates';
include '../includes/app_top.php';
include '../config/db.php';

$today = date('Y-m-d');


$sql = "SELECT c.child_name, p.full_name, v.vaccine_name, vs.due_date
        FROM vaccination_schedule vs
        JOIN child c   ON c.child_id   = vs.child_id
        JOIN parent p  ON p.parent_id  = c.parent_id
        JOIN vaccine v ON v.vaccine_id = vs.vaccine_id
        WHERE NOT EXISTS (SELECT 1 FROM booking b
                          WHERE b.child_id = vs.child_id AND b.vaccine_id = vs.vaccine_id
                          AND b.vaccine_status = 'Vaccinated')
        ORDER BY vs.due_date";
$result = mysqli_query($conn, $sql);
?>

<div class="card-box">
  <h5 class="mb-3">Baaqi Vaccinations (sab bachay)</h5>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>Bacha</th><th>Parent</th><th>Vaccine</th><th>Due Date</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><strong><?php echo htmlspecialchars($row['child_name']); ?></strong></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['vaccine_name']); ?></td>
          <td><?php echo $row['due_date']; ?></td>
          <td>
            <?php if ($row['due_date'] < $today) { ?>
              <span class="badge-soft b-red">Overdue</span>
            <?php } else { ?>
              <span class="badge-soft b-blue">Upcoming</span>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
