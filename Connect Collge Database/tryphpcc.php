<?php 
$server = "localhost"; 
$username = "root";
$password = ""; 
$database = "CCWeb"; 
$port = 3306;

$conn = new mysqli($server, $username, $password, $database, $port); 

if ($conn->connect_error) { 
   die("<b>Connection failed:</b> " . $conn->connect_error);
}

$type = $_GET['type'] ?? 'students';

if ($type === 'teachers') {
    echo "<h3>Teachers Information</h3>";
    $result = $conn->query("SELECT * FROM teacher");
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr><th>ID</th><th>Name</th><th>Email</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['teacherID']}</td>
                    <td>{$row['teacherName']}</td>
                    <td>{$row['email']}</td>
                
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No teacher data found.</p>";
    }
} else {
    echo "<h3>Student Information</h3>";
    $result = $conn->query("SELECT * FROM student");
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr><th>ID</th><th>Name</th><th>Contact Number</th><th>Email</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['studentID']}</td>
                    <td>{$row['studentName']}</td>
                    <td>{$row['ContactNumber']}</td>
                    <td>{$row['email']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No student data found.</p>";
    }
}

$conn->close();
?>
