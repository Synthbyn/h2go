<?php
// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "h2go_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Function to sanitize input
function sanitize($input) {
    global $conn;
    return $conn->real_escape_string(trim($input));
}

// Function to check if user is logged in
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

// Function to check user role
function check_role($required_role,$bypass = false) {

    if ($_SESSION['role'] == "Admin" && $bypass) return;



    if ($_SESSION['role'] != $required_role) {
        echo "<script>alert('Access Denied!'); window.location='index.php';</script>";
        exit;
    }
}

// Function to generate receipt number
function generate_receipt() {
    return "RCP-" . date("YmdHis") . "-" . rand(1000, 9999);
}

// Function to format date
function format_date($date) {
    return date("M d, Y h:i A", strtotime($date));
}
?>