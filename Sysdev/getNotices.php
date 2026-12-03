<?php
// ==========================================================
// PUBLIC ENDPOINT: Returns all APPROVED notices as JSON
// ==========================================================
include "dbaconnection.php";

header('Content-Type: application/json');

$notices = [];

// Only return Approved notices (public view)
$sql = "SELECT notice_id, title, description, category, image, posted_by, date_posted 
        FROM notices 
        WHERE status = 'Approved' 
        ORDER BY date_posted DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
}

$conn->close();

echo json_encode($notices);
?>