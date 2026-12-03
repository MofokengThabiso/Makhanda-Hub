<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create system user</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
   <?php 
include "dbaconnection.php";  
 
if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    // Initialize variables with isset() and trim() 
    $idnumber    = isset($_POST["idnumber"]) ? trim($_POST["idnumber"]) : ""; 
    $surname     = isset($_POST["surname"]) ? trim($_POST["surname"]) : ""; 
    $firstname   = isset($_POST["firstname"]) ? trim($_POST["firstname"]) : ""; 
    $gender      = isset($_POST["gender"]) ? trim($_POST["gender"]) : ""; 
    $userrole    = isset($_POST["userrole"]) ? trim($_POST["userrole"]) : ""; 
    $username    = isset($_POST["username"]) ? trim($_POST["username"]) : ""; 
    $pword       = isset($_POST["pword"]) ? trim($_POST["pword"]) : ""; 
    $physAddress = isset($_POST["physAddress"]) ? trim($_POST["physAddress"]) : ""; 
    $contact     = isset($_POST["contact"]) ? trim($_POST["contact"]) : ""; 
    $email       = isset($_POST["email"]) ? trim(htmlspecialchars($_POST["email"])) : ""; // Sanitize and trim 
    $ward        = isset($_POST["ward"]) ? trim($_POST["ward"]) : ""; 
     

    if (!preg_match("/^[a-zA-Z\s]+$/", $firstname)) { 
        echo "<script> alert('Error: First name must contain letters only.');
                history.back();
            </script>";       
        exit();     
    } 
     if (!preg_match("/^[a-zA-Z\s]+$/", $surname)) { 
        echo "<script> alert('Error: Surname must contain letters only.');
                history.back();
            </script>"; 
        exit(); 
    } 
     if (!preg_match("/^[0-9]+$/", $idnumber)) { 
        echo "<script> alert('Error: ID must contain numbers only.');
                history.back();
            </script>"; 
        exit();
    }


    $hash_pword  = !empty($pword) ? password_hash($pword, PASSWORD_DEFAULT) : ""; 

    if (empty($ward) && !empty($physAddress)){
        $wardAllocation = [
        "rural settlements"  => "Ward 1", 
        "farms"              => "Ward 1", 
        "nceme"              => "Ward 2", 
        "ncame"              => "Ward 2", 
        "nampondo"           => "Ward 2", 
        "oatlands"           => "Ward 3", 
        "oatlands valley"    => "Ward 3", 
        "tantyi"             => "Ward 4", 
        "rural land"         => "Ward 4", 
        "joza"               => "Ward 5", 
        "xolani"             => "Ward 8", 
        "hlalani"            => "Ward 9", 
        "eluxolweni"         => "Ward 9", 
        "vukani"             => "Ward 13", 
        "alicedale"          => "Ward 14", 
        "seven fountains"    => "Ward 14", 
        "riebeek east"       => "Ward 14", 
        "salem"              => "Ward 14", 
        "sidbury"            => "Ward 14", 
        // General / Shared Western Areas 
        "west hill"          => "Ward 3", 
        "central"            => "Ward 3", 
        "rhodes"             => "Ward 3" 
        ];

    $addressLower = strtolower($physAddress); 
    // Search for matches in the user's address 
    foreach ($wardAllocation as $suburb => $assignedWard) { 
        if (strpos($addressLower, $suburb) !== false) { 
            $ward = $assignedWard; 
            break; // Match found 
        } 
    } 
    // Default fallback if address contains no recognized keywords 
    if (empty($ward)) { 
        $ward = "Unassigned";  
    } 
} 
 
 
    // Prepare MySQLi statement 
    $stmt = $conn->prepare("INSERT INTO myusers (idnumber, surname, firstname, gender, userrole, username, pword, ward, physAddress, contact, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"); 
    $stmt->bind_param("issssssssis", $idnumber, $surname, $firstname, $gender, $userrole, $username, $hash_pword, $ward, $physAddress, $contact, $email);

    if ($stmt->execute()) {  
        echo "<script>alert('$firstname  $surname  record was successfully created');
                    window.location.href='signin.html';
            </script>";
        #header("Location: signin.html");  
        #echo $firstname . " " . $surname . " record was successfully created <br>"; 
        #echo "<p><a href=\"signin.html\">SignIn</a></p>"; 
    } else { 
        die("Record could not be created: " . $conn->error."<br> <p><a href=\"UserRegform.html\">Back to Registration</a></p>");
        #echo "<p><a href=\"UserRegform.html\">Back to Registration</a></p>";
    }
    $stmt->close();
} 
$conn->close();
?>
</body>
</html>