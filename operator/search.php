<?php
include "dbconn.php";

// Initialize search variable
$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

// Modify SQL query to include search functionality
$sql = "SELECT r_ID, s_no, s_block, s_floor, plate_no, date, status
        FROM precord
        LEFT JOIN pslot ON precord.s_ID = pslot.s_ID
        WHERE del_stat = '1' AND status = 'IN'";

if (!empty($search)) {
    $sql .= " AND s_no LIKE '%$search%'";
}

$result = $conn->query($sql);

// Generate table rows
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['s_no'] . "</td>";
    echo "<td>" . $row['s_block'] . "</td>";
    echo "<td>" . $row['s_floor'] . "</td>";
    echo "<td>" . $row['plate_no'] . "</td>";
    echo "<td>" . $row['date'] . "</td>";
    echo "<td>
            <a href='a-precord-edit.php?id=" . $row["r_ID"] . "'><img src='editlogo.png' alt='Edit'></a>
          </td>";
    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='6' class='text-center'>No records found</td></tr>";
}
?>
