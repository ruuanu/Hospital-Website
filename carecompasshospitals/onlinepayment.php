<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "carecompasshospitals"; 

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hospital = $_POST['hospital'];
    $invoice_no = $_POST['invoice_no'];
    $patient_name = $_POST['patient_name'];
    $amount = $_POST['amount'];
    $payer_name = $_POST['payer_name'];
    $nationalId = $_POST['nationalId'];
    $contact_no = $_POST['contact_no'];
    $address = $_POST['address'];
    $payment_type = $_POST['payment_type'];

    if (empty($hospital) || empty($invoice_no) || empty($patient_name) || empty($amount) || 
        empty($payer_name) || empty($nationalId) || empty($contact_no) || empty($address) || 
        empty($payment_type)) {
        die("<script>alert('Please fill in all fields.'); window.history.back();</script>");
    }
    $stmt = $conn->prepare("INSERT INTO online_payment 
        (hospital, invoice_no, patient_name, amount, payer_name, nationalId, contact_no, address, payment_type) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdsssss", $hospital, $invoice_no, $patient_name, $amount, 
        $payer_name, $nationalId, $contact_no, $address, $payment_type);

    if ($stmt->execute()) {
        echo "Payment Details Saved Successfully, Thank You!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>
