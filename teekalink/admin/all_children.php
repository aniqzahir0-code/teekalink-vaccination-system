<?php
$role = 'admin'; $title = 'All Children'; $active = 'all_children';
include '../includes/app_top.php';
include '../config/db.php';

$result = mysqli_query($conn, "SELECT c.*, p.full_name, p.phone
                               FROM child c
                               JOIN parent p ON p.parent_id = c.parent_id
                               ORDER BY c.child_id DESC");
?>

<div class="card-box">
  <h5 class="mb-3">Registered Children</h5>
    <input type="text" id="search" class="form-control mb-3" style="max-width:320px"
         placeholder="Bachay ya parent ka naam likhein..." oninput="searchChildren()">
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr><th>#</th><th>Bacha</th><th>Parent</th><th>Phone</th><th>Date of Birth</th><th>Gender</th><th>Blood Group</th></tr>
      </thead>
      <tbody id="rows">
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['child_id']; ?></td>
          <td><strong><?php echo htmlspecialchars($row['child_name']); ?></strong></td>
          <td><?php echo htmlspecialchars($row['full_name']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo $row['dob']; ?></td>
          <td><?php echo $row['gender']; ?></td>
          <td><?php echo $row['blood_group']; ?></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>
<script>
function searchChildren() {
  var q = document.getElementById('search').value;

  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'search_children.php?q=' + encodeURIComponent(q), true);
  xhr.onload = function () {
    document.getElementById('rows').innerHTML = xhr.responseText;
  };
  xhr.send();
}
</script>


<?php include '../includes/app_bottom.php'; ?>
