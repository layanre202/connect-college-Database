<?php 
$server = "localhost"; 
$username = "root";
$password = ""; 
$database = "CCWeb"; 
$port = 3306;
 
$conn = new mysqli ($server, $username, $password, $database, $port); 
If ( $conn->connect_error) { 

   die ("<b>Connection failed:</b> " . $conn->connect_error);
   }
   
   
 $type = $_GET['type'] ?? 'student';
 
 if ($type === 'teacher') {
	 echo "<h3>Teachers Information</h3>";
	 $result = $conn->query ("SELECT * FROM teacher ");
	 if ($result->num_rows > 0){
		 echo"<table><tr><th><ID></th><th>Name</th><th>Subject</th><th>Email</th></tr>";
		 while($row = $result->fetch_assos()){
			 echo "<tr><td>{$row['teacherID']}</td><td>{$row['teacherName']}</td><td>{$row['email']}</td></tr>";
		 }
		 echo"</table>"
	 }
 }else {
	 echo"<h3>Student information</h3>"
	 $result = $conn->query ("SELECT * FROM student ");
	 if ($result->num_rows > 0){
		  echo"<table><tr><th><ID></th><th>Name</th><th>Contact</th><th>Email</th></tr>";
		 while($row = $result->fetch_assos()){
			 echo "<tr><td>{$row['studentID']}</td><td>{$row['studentName']}</td><td>{$row['email']}</td></tr>";
		 }
		 echo"</table>"
	 }
		 	 
   
$conn->close();