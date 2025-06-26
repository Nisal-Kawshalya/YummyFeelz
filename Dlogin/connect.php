<?php
// Database configuration
$hostname = "localhost"; // Replace with your database server name
$username = "root2"; // Replace with your database username
$password = "12345"; // Replace with your database password
$database = "yummy"; // Replace with your database name

// Create connection
//$conn=mysqli_connect($hostname,$username,$password,$database);
$conn=new mysqli($hostname,$username,$password,$database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
/*else{
}
*/
?>



