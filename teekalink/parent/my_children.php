<?php
$role = 'parent'; $title = 'My Children'; $active = 'my_children';
include '../includes/app_top.php';
include '../config/db.php';

$parent_id = (int) $_SESSION['user_id'];


$result = mysqli_query($conn, "SELECT * FROM child WHERE parent_id = $parent_id ORDER BY child_id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Mere Bachay</h5>
  <a href="add_child.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Child</a>
</div>

<div class="card-box">
  <?php if (mysqli_num_rows($result) == 0) { ?>
    <p class="text-muted mb-0">Abhi koi bacha add nahi hua. Upar "Add Child" dabayein.</p>
  <?php } else { ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Gender</th>
            <th>Blood Group</th>
            <th>Schedule</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
          ?>
            <tr>
              <td><?php echo $no; ?></td>
              <td><strong><?php echo htmlspecialchars($row['child_name']); ?></strong></td>
              <td><?php echo $row['dob']; ?></td>
              <td><?php echo $row['gender']; ?></td>
              <td><?php echo $row['blood_group']; ?></td>
              <td>
  <a href="vaccination_dates.php?child_id=<?php echo $row['child_id']; ?>" class="btn btn-sm btn-outline-primary">Dekhein</a>
  <a href="edit_child.php?child_id=<?php echo $row['child_id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
</td>
            </tr>
          <?php
            $no++;
          }
          ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

<?php include '../includes/app_bottom.php'; ?>
