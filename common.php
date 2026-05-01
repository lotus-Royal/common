<?php
$servername ="localhost";
$username = "UserID";
$password = "Password";
$dbname = "common_database";

$conn = common_database($servername, $username, $password,$dbname);

if ($conn->connection_error){
    die("conncection_fail:". $conn->connection_error);
}

//Get data from html form
$FullName =$_POST["FullName"];
$Email = $_POST['Email'];
$Address = $_POST['Address'];
$PhoneNumber = $_POST['PhoneNumber'];
$UserID = $_POST['UserID'];
$Password = $_POST['Password'];


$sql = ("INSERT INTO user_info(FullName,Email,Address,PhoneNumber,UserID,Password)
VALUES(?,?,?,?,?,?)");


$stmt->bind_param("ssssss", $FullName, $Email, $Address, $PhoneNumber, $UserID, $Password);

// Execute
if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>
?>