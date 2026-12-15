<?php
$role = 'admin'; $title = 'Vaccine List'; $active = 'vaccine_list';
include '../includes/app_top.php';
include '../config/db.php';

$message = "";


if (isset($_POST['save'])) {
    $vaccine_name    = mysqli_real_escape_string($conn, $_POST['vaccine_name']);
    $description     = mysqli_real_escape_string($conn, $_POST['description']);
    $recommended_age = mysqli_real_escape_string($conn, $_POST['recommended_age']);

    mysqli_query($conn, "INSERT INTO vaccine (vaccine_name, description, recommended_age)
                         VALUES ('$vaccine_name', '$description', '$recommended_age')");

    
    $new_id = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO hospital_vaccine (hospital_id, vaccine_id, availability)
                         SELECT hospital_id, $new_id, 'Available' FROM hospital");

    $message = "Nayi vaccine add ho gayi";
}

$total_hospitals = get_count($conn, "SELECT COUNT(*) FROM hospital");

$result = mysqli_query($conn, "SELECT v.*,
            (SELECT COUNT(*) FROM hospital_vaccine hv
              WHERE hv.vaccine_id = v.vaccine_id AND hv.availability = 'Available') AS available_in
            FROM vaccine v ORDER BY v.vaccine_id");
?>

<?php if ($message != "") { ?><div class="alert alert-success"><?php echo $message; ?></div><?php } ?>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card-box">
      <h5 class="mb-3">Vaccines</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr><th>#</th><th>Vaccine</th><th>Detail</th><th>Umar</th><th>Availability</th></tr>
          </thead>
          <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?php echo $row['vaccine_id']; ?></td>
              <td><strong><?php echo htmlspecialchars($row['vaccine_name']); ?></strong></td>
              <td><?php echo htmlspecialchars($row['description']); ?></td>
              <td><?php echo htmlspecialchars($row['recommended_age']); ?></td>
              <td>
                <?php if ($row['available_in'] > 0) { ?>
                  <span class="badge-soft b-green text-nowrap">Available (<?php echo $row['available_in']; ?>/<?php echo $total_hospitals; ?>)</span>
                <?php } else { ?>
                  <span class="badge-soft b-red">Unavailable</span>
                <?php } ?>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card-box">
      <h5 class="mb-3">Nayi Vaccine</h5>
      <form method="post" action="vaccine_list.php">
        <label class="form-label">Name</label>
        <input type="text" name="vaccine_name" class="form-control mb-3" required>
        <label class="form-label">Detail</label>
        <input type="text" name="description" class="form-control mb-3">
        <label class="form-label">Umar (Birth, 6 weeks, 9 months)</label>
        <input type="text" name="recommended_age" class="form-control mb-3" required>
        <button type="submit" name="save" class="btn btn-primary w-100">Add Vaccine</button>
      </form>
    </div>
  </div>
</div>

<?php include '../includes/app_bottom.php'; ?>
