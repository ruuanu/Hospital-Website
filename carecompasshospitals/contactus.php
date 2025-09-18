<?php
$branch = $_POST["branch"];
$name = $_POST["name"];
$nid = $_POST["nid"];
$message = $_POST["message"]; 
$terms = filter_input(INPUT_POST, "terms", FILTER_VALIDATE_BOOL);

if ( ! $terms) {
    die("Terms must be accepted");
}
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
$sql = "INSERT INTO message (branch, name, nid, message)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_stmt_init($conn);

if ( ! mysqli_stmt_prepare($stmt, $sql)) {
    die(mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "ssii",
                       $branch, 
                       $name, 
                       $nid, 
                       $message);

mysqli_stmt_execute($stmt);


echo "Your Inquiry Saved.";

