<?php

session_start();

require 'dbaconnection.php';


if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();
}


if ($_SESSION['userrole'] !== "Administrator" && $_SESSION['userrole'] !== "Councillor") {
    die("Access denied");
}


$sql = "SELECT * FROM incidents ORDER BY incident_id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Incidents</title>
</head>

<body>

<h1>Manage Incidents</h1>

<table border="1">
    <tr>
        <th>Incident ID</th>
        <th>Incident Type</th>
        <th>Description</th>
        <th>Location</th>
        <th>Status</th>
        <th>Date Reported</th>
        <th>Actions</th>
    </tr>

<?php

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . htmlspecialchars($row['incident_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['incident_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['incident_description']) . "</td>";
        echo "<td>" . htmlspecialchars($row['incident_adresss']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "<td>" . htmlspecialchars($row['created_datetime']) . "</td>";

        echo "<td>";
        echo "<a href='update_incident.php?id=" . $row['incident_id'] . "'>Update</a> | ";
        echo "<a href='delete_incident.php?id=" . $row['incident_id'] . "'>Delete</a>";
        echo "</td>";

        echo "</tr>";
    }

} else {

    echo "<tr>";
    echo "<td colspan='7'>No incidents found.</td>";
    echo "</tr>";
}

?>

</table>

<br>

<a href="signin.html">
    <button>Back to Login</button>
</a>

</body>
</html>

<?php

$conn->close();

?>