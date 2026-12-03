<?php
session_start();

// ==========================================================
// SECURITY: Only the Manager can delete notices
// ==========================================================
if (!isset($_SESSION['username'])) {
    header("Location: signin.html");
    exit();
}

if (($_SESSION['userrole'] ?? '') !== 'Manager') {
    die("<div style='padding: 50px; text-align: center; font-family: sans-serif; background: #000; height: 100vh;'>
            <h2 style='color: #dc3545;'>Access Denied</h2>
            <p style='color: #b0b0b0;'>Only the Manager can delete notices.</p>
            <br><a href='index.php' style='color: #cc5500; text-decoration: none;'>← Back to Home</a>
         </div>");
}

include "dbaconnection.php";

// ==========================================================
// VALIDATE ID
// ==========================================================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: manageNotices.php");
    exit();
}

$id = (int)$_GET['id'];

// ==========================================================
// FETCH IMAGE PATH FIRST (so we can delete the file)
// ==========================================================
$image_path = "";
$stmt = $conn->prepare("SELECT image FROM notices WHERE notice_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $image_path = $row['image'];
}
$stmt->close();

// ==========================================================
// DELETE THE NOTICE
// ==========================================================
$stmt = $conn->prepare("DELETE FROM notices WHERE notice_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// ==========================================================
// DELETE THE IMAGE FILE FROM DISK (if it exists)
// ==========================================================
if (!empty($image_path) && file_exists($image_path)) {
    @unlink($image_path);
}

$conn->close();

// ==========================================================
// REDIRECT BACK TO MANAGE NOTICES
// ==========================================================
header("Location: manageNotices.php");
exit();
?>