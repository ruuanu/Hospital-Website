<?php
$username = $_POST["username"];
$password = $_POST["password"];

$host = "localhost";
$dbname = "carecompasshospitals";
$db_username = "root"; 
$db_password = ""; 

$conn = mysqli_connect($host, $db_username, $db_password, $dbname);

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}
$sql = "INSERT INTO signin (username, password) VALUES (?, ?)";

$stmt = mysqli_stmt_init($conn);

if (!mysqli_stmt_prepare($stmt, $sql)) {
    die("SQL Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ss", $username, $password);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "Your Sign In successful!.";

?>
