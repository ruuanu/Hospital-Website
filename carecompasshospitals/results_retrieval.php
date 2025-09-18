<?php
$patientIdResults = $_POST["patientIdResults"];
$testId = $_POST["testId"];

$host = "localhost";
$dbname = "carecompasshospitals";  
$username = "root";
$passwors = "";

$conn = mysqli_connect(hostname: $host, 
                       username: $username, 
                       password: $passwors, 
                       database: $dbname);

if (mysqli_connect_errno()) {
    die("Connection error: " . mysqli_connect_error());
}
$sql = "INSERT INTO lab_results (patientIdResults, testId)
        VALUES (?, ?)";

$stmt = mysqli_stmt_init($conn);

if ( ! mysqli_stmt_prepare($stmt, $sql)) {
    die(mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ss",
                       $patientIdResults, 
                       $testId);

mysqli_stmt_execute($stmt);

echo "Your Lab Results are loading, Please wait!";