<?php
// Connect to Database
$conn = new mysqli("localhost", "root", "", "school-db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST["student_name"];
    $dob = $_POST["dob"];
    $grade = $_POST["grade"];
    $parent_name = $_POST["parent_name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (student_name, dob, grade, parent_name, phone, email, password) VALUES ('$student_name', '$dob', '$grade', '$parent_name', '$phone', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration Successful!'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>