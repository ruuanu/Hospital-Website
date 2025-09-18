<?php
error_reporting(E_ALL);
ini_set('display_errors' , 1);

$servername = "localhost";
$username = "root";
$passwors = "";
$dbname = "carecompasshospitals";  

$conn = new mysqli($servername, $username, $passwors, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $lastName = $conn->real_escape_string($_POST['lastName']);
    $email = $conn->real_escape_string($_POST['email']);
    $id = $conn->real_escape_string($_POST['id']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $dob = $conn->real_escape_string($_POST['dob']);
    $hospital = $conn->real_escape_string($_POST['hospital']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $address = $conn->real_escape_string($_POST['address']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);


$sql = "INSERT INTO users (firstName, lastName, email, id, phone, dob, hospital, gender, address, username, password)
        VALUES ('$firstName', '$lastName', '$email', '$id', '$phone', '$dob', '$hospital', '$gender', '$address', '$username', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Registration successful!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close(); 
} else {
    echo "Invalid request.";
}
?>
