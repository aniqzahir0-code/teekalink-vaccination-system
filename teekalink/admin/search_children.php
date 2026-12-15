<?php
session_start();


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    exit;
}

include '../config/db.php';

$q = "";
if (isset($_GET['q'])) {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
}

$result = mysqli_query($conn, "SELECT c.*, p.full_name, p.phone
                               FROM child c
                               JOIN parent p ON p.parent_id = c.parent_id
                               WHERE c.child_name LIKE '%$q%' OR p.full_name LIKE '%$q%'
                               ORDER BY c.child_id DESC");

if (mysqli_num_rows($result) == 0) {
    echo '<tr><td colspan="7" class="text-muted">Koi bacha nahi mila.</td></tr>';
}

while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr>';
    echo '<td>' . $row['child_id'] . '</td>';
    echo '<td><strong>' . htmlspecialchars($row['child_name']) . '</strong></td>';
    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
    echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
    echo '<td>' . $row['dob'] . '</td>';
    echo '<td>' . $row['gender'] . '</td>';
    echo '<td>' . $row['blood_group'] . '</td>';
    echo '</tr>';
}
?>