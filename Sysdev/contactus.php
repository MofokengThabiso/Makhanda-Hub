<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
   <?php 
include "dbaconnection.php";  
 
if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    // Initialize variables with isset() and trim() 

    $fullname = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject'])? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
 
    // Prepare MySQLi statement 
    $sql = "INSERT INTO contacts (fullname, email, subject, message) VALUES (?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss",$fullname, $email, $subject, $message);
    

    if ($stmt->execute()) {  
        echo "<script>alert('$fullname your query is on its way to us, expect communication from us within 24 hours');
                    window.location.href='index.php';
            </script>";
    } else { 
        die("Query not created: " . $conn->error."<br> <p><a href=\"index.php\">Back to Home</a></p>");
    }
    $stmt->close();
} 
$conn->close();
?>
</body>
</html>