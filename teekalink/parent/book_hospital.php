<?php
$role = 'parent'; $title = 'Book Hospital'; $active = 'book_hospital';
include '../includes/app_top.php';
include '../config/db.php';

$parent_id = (int) $_SESSION['user_id'];
$message = "";
$error   = "";


$selected_child   = 0;
$selected_vaccine = 0;
if (isset($_GET['child_id']))   { $selected_child   = (int) $_GET['child_id']; }
if (isset($_GET['vaccine_id'])) { $selected_vaccine = (int) $_GET['vaccine_id']; }

if (isset($_POST['book'])) {

    $child_id    = (int) $_POST['child_id'];
    $vaccine_id  = (int) $_POST['vaccine_id'];
    $hospital_id = (int) $_POST['hospital_id'];
    $booking_date = mysqli_real_escape_string($conn, $_POST['booking_date']);
    $booking_time = mysqli_real_escape_string($conn, $_POST['booking_time']);

    $selected_child   = $child_id;
    $selected_vaccine = $vaccine_id;

    
    $r1 = mysqli_query($conn, "SELECT child_id FROM child WHERE child_id = $child_id AND parent_id = $parent_id");

    
    $r2 = mysqli_query($conn, "SELECT id FROM hospital_vaccine
                               WHERE hospital_id = $hospital_id AND vaccine_id = $vaccine_id
                               AND availability = 'Available'");


    $r3 = mysqli_query($conn, "SELECT booking_id FROM booking
                               WHERE child_id = $child_id AND vaccine_id = $vaccine_id
                               AND request_status IN ('Pending', 'Approved')");

    if (mysqli_num_rows($r1) == 0) {
        $error = "Yeh bacha aap ka nahi hai.";
    } elseif ($booking_date < date('Y-m-d')) {
        $error = "Guzri hui tareekh nahi chun sakte.";
    } elseif (mysqli_num_rows($r2) == 0) {
        $error = "Is hospital mein yeh vaccine abhi available nahi hai.";
    } elseif (mysqli_num_rows($r3) > 0) {
        $error = "Is bachay ki is vaccine ki request pehle se maujood hai.";
    } else {
        $sql = "INSERT INTO booking (parent_id, child_id, hospital_id, vaccine_id,
                                     booking_date, booking_time, request_status, vaccine_status)
                VALUES ($parent_id, $child_id, $hospital_id, $vaccine_id,
                        '$booking_date', '$booking_time', 'Pending', 'Pending')";
        mysqli_query($conn, $sql);
        $message = "Request bhej di gayi hai. Admin ke approve karne ka intezar karein.";
    }
}

$children  = mysqli_query($conn, "SELECT * FROM child WHERE parent_id = $parent_id");
$vaccines  = mysqli_query($conn, "SELECT * FROM vaccine");
$hospitals = mysqli_query($conn, "SELECT * FROM hospital");
?>

<div class="row"><div class="col-lg-8">
  <div class="card-box">
    <h5 class="mb-3">Hospital Appointment Request</h5>

    <?php if ($message != "") { ?>
      <div class="alert alert-success"><?php echo $message; ?> <a href="my_requests.php">My Requests dekhein</a></div>
    <?php } ?>
    <?php if ($error != "") { ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post" action="book_hospital.php">
      <div class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Bacha</label>
          <select name="child_id" class="form-select" required>
            <?php while ($c = mysqli_fetch_assoc($children)) { ?>
              <option value="<?php echo $c['child_id']; ?>"
                <?php if ($c['child_id'] == $selected_child) { echo "selected"; } ?>>
                <?php echo htmlspecialchars($c['child_name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Vaccine</label>
          <select name="vaccine_id" class="form-select" required>
            <?php while ($v = mysqli_fetch_assoc($vaccines)) { ?>
              <option value="<?php echo $v['vaccine_id']; ?>"
                <?php if ($v['vaccine_id'] == $selected_vaccine) { echo "selected"; } ?>>
                <?php echo htmlspecialchars($v['vaccine_name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-12">
          <label class="form-label">Hospital</label>
          <select name="hospital_id" class="form-select" required>
            <?php while ($h = mysqli_fetch_assoc($hospitals)) { ?>
              <option value="<?php echo $h['hospital_id']; ?>">
                <?php echo htmlspecialchars($h['hospital_name'] . " - " . $h['location']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Date</label>
          <input type="date" name="booking_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Time</label>
          <input type="time" name="booking_time" class="form-control" required>
        </div>
      </div>

      <div class="mt-4">
        <button type="submit" name="book" class="btn btn-primary">Send Request</button>
      </div>
    </form>
  </div>
</div></div>

<?php include '../includes/app_bottom.php'; ?>
