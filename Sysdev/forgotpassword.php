<?php
include 'dbaconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idnumber = isset($_POST["idnumber"]) ? trim($_POST["idnumber"]) : '';
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : '';
    $pword    = isset($_POST["pword"]) ? trim($_POST["pword"]) : '';

    if (empty($idnumber) || empty($username) || empty($pword)) {
        die("<script>alert('All fields are required.');</script>");
    }

    $sql_check = "SELECT idnumber FROM myusers WHERE idnumber = ? AND username = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ss", $idnumber, $username);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        $hash_pword = password_hash($pword, PASSWORD_DEFAULT);

        $sql_update = "UPDATE myusers SET pword = ? WHERE idnumber = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ss", $hash_pword, $idnumber);

        if ($stmt_update->execute()) {
            echo "<script>alert('Password reset successful!'); location.href='signin.html';</script>";
        } else {
            echo "<script>alert('Password reset failed. Please try again.');</script>";
        }
        $stmt_update->close();
    } else {
        echo "<script>alert('Invalid ID Number or Username.');</script>";
    }

    $stmt_check->close();
    $conn->close();

} else {
    die("Invalid request method.");
}
?>
