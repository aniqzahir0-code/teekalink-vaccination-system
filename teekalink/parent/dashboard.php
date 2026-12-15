<?php
$role = 'parent'; $title = 'Parent Dashboard'; $active = 'dashboard';
include '../includes/app_top.php';
include '../config/db.php';

$pid   = (int) $_SESSION['user_id'];
$today = date('Y-m-d');

$my_children = get_count($conn, "SELECT COUNT(*) FROM child WHERE parent_id = $pid");
$my_requests = get_count($conn, "SELECT COUNT(*) FROM booking WHERE parent_id = $pid");
$completed   = get_count($conn, "SELECT COUNT(*) FROM booking WHERE parent_id = $pid AND vaccine_status = 'Vaccinated'");

// Agle 14 din mein due ya guzri hui (jo abhi lagi nahi) vaccines
$sql = "SELECT c.child_name, v.vaccine_name, vs.due_date
        FROM vaccination_schedule vs
        JOIN child c   ON c.child_id   = vs.child_id
        JOIN vaccine v ON v.vaccine_id = vs.vaccine_id
        WHERE c.parent_id = $pid
          AND vs.due_date <= DATE_ADD(CURDATE(), INTERVAL 14 DAY)
          AND NOT EXISTS (SELECT 1 FROM booking b
                          WHERE b.child_id = vs.child_id AND b.vaccine_id = vs.vaccine_id
                          AND b.vaccine_status = 'Vaccinated')
        ORDER BY vs.due_date LIMIT 8";
$upcoming = mysqli_query($conn, $sql);
$upcoming_count = mysqli_num_rows($upcoming);
?>

<div class="card-box mb-4" style="background:linear-gradient(135deg,#4338ca,#db2777);color:#fff;border:0">
  <h4 class="fw-bold mb-1">Assalam o Alaikum, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h4>
  <p class="mb-0 opacity-75">Aap ki <?php echo $upcoming_count; ?> vaccinations jald due hain.</p>
</div>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-indigo"><i class="bi bi-emoji-smile"></i></div>
    <div><h3><?php echo $my_children; ?></h3><small>My Children</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-amber"><i class="bi bi-calendar-event"></i></div>
    <div><h3><?php echo $upcoming_count; ?></h3><small>Jald Due</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-blue"><i class="bi bi-check2-circle"></i></div>
    <div><h3><?php echo $completed; ?></h3><small>Completed</small></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico ico-violet"><i class="bi bi-send-check"></i></div>
    <div><h3><?php echo $my_requests; ?></h3><small>Requests</small></div></div></div>
</div>

<div class="card-box">
  <h5 class="mb-3">Upcoming Vaccinations</h5>
  <?php if ($upcoming_count == 0) { ?>
    <p class="text-muted mb-0">Abhi koi vaccine due nahi.</p>
  <?php } ?>
  <?php while ($row = mysqli_fetch_assoc($upcoming)) { ?>
    <div class="notice">
      <div class="dot ico-amber"><i class="bi bi-capsule"></i></div>
      <div class="flex-fill">
        <strong><?php echo htmlspecialchars($row['vaccine_name']); ?></strong>
        <span class="text-muted">&middot; <?php echo htmlspecialchars($row['child_name']); ?></span><br>
        <small class="text-muted"><i class="bi bi-calendar3"></i> <?php echo $row['due_date']; ?></small>
      </div>
      <?php if ($row['due_date'] < $today) { ?>
        <span class="badge-soft b-red">Overdue</span>
      <?php } else { ?>
        <span class="badge-soft b-blue">Upcoming</span>
      <?php } ?>
    </div>
  <?php } ?>
</div>

<?php include '../includes/app_bottom.php'; ?>
