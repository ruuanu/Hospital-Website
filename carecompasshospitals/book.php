<?php
$doctorName = $_POST["doctorName"] ?? null;
$hospital = $_POST["hospital"] ?? null;
$specialization = $_POST["specialization"] ?? null;
$nic = $_POST["nic"] ?? null;
$appointmentDate = $_POST["appointmentDate"] ?? null;

$host = "localhost";
$dbname = "carecompasshospitals";
$username = "root";
$password = ""; 

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}
$sql = "INSERT INTO book (doctorName, hospital, specialization, nic, appointmentDate) 
        VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_stmt_init($conn);

if (!mysqli_stmt_prepare($stmt, $sql)) {
    die("SQL error: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "sssss", $doctorName, $hospital, $specialization, $nic, $appointmentDate);

if (!mysqli_stmt_execute($stmt)) {
    die("Error executing query: " . mysqli_error($conn));
}
echo "Doctor Channeling is Successful.";
mysqli_close($conn);
?>
