<?php

include "dbaconnection.php";

if(isset($_GET['idnumber'])) {

    $idnumber = $_GET['idnumber'];

    // Prepare delete query
    $newSql = "INSERT INTO deleted_users (idnumber, surname, firstname, gender, userrole, username, pword, ward, phyaddress, contact, email) SELECT 
    idnumber, surname, firstname, gender, userrole, username, pword, ward, physAddress, contact, email FROM myusers WHERE idnumber = ?";
    $backup = $conn->prepare($newSql);

    if($backup === false){
        die("Backup prepare failed ". $conn->error);
    }

    $backup->bind_param("s", $idnumber);

    if($backup->execute()){
        $sql = "DELETE FROM myusers WHERE idnumber = ?";

        $stmt = $conn->prepare($sql);

        if($stmt === false){
            die("Prepare failed: ".$conn->error);
        }

        $stmt->bind_param("s", $idnumber);

        if($stmt->execute()) {

            echo "<br>";

            echo "User deleted successfully.";

            echo "<p><a href='displayusers.php'>
            <button>Back to Users</button>
            </a></p>";

        } else {

            echo "Delete failed: ".$stmt->error;

        }
        $stmt->close();
    }else{
        echo "Backup Execute failed ".$backup->error;
    }


    $backup->close();

} else {

    echo "No user selected.";

}

$conn->close();
#mysqli_exit($conn);
?>