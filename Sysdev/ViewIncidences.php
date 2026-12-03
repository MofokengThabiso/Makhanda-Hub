<?php
include 'dbaconnection.php'; // copies all the code from the file to this section
//query to search a record matching login details
$sql=  "SELECT * FROM incidents";
$result = $conn->query($sql); //executes a query as store results in variable
if($result->num_rows > 0) {
    // checks if a matching record is found
    //creates table headers
    echo "<p><h2>All record(s) found in the table </h2> </p>";
    echo "<center><table width=\"90%\" bgcolor= \"lightblue\"><tr bgcolor=\"orange\">
    <th>incident_id</th>
    
    <th>idnumber</th>
    <th>incident_type</th>
    <th>WARD</th>
    <th>incident_description</th>
    <th>incident_address </th>
    <th>status</th>
    <th>created_datetime </th>
    <th>priority</th>
    <th>picture</th>

    </tr>";
    //Display all matching records
    while($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row["incident_id"]."</td>
           
            <td>".$row["idnumber"]."</td>
            <td>".$row["incident_type"]."</td>
            <td>".$row["ward"]."</td>
            <td>".$row["incident_description"]."</td>
            <td>".$row["incident_address"]."</td>
            <td>".$row["status"]."</td>
            <td>".$row["created_datetime"]."</td>
            <td>".$row["priority"]."</td>
            <td>".$row["picture"]."</td>
        </tr>";
    }
    echo "</table></center>";
    echo "<p><a href=\"signin.html\"><button>Back to Login</button></a></p>";

} else {
echo "<p>No matching record found. Try using other search criteria </p>";
}
$conn->close();




?>