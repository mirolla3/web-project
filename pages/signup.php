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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="../styles/signup.css">
</head>
<body>
    <div class="signup-container">
        <h2>Student Registration</h2>
        <form method="POST" action="signup.php">
            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <label>Grade</label>
            <select name="grade" required>
                <option value="">Select Grade</option>
                <option value="Grade 1">Grade 1</option>
                <option value="Grade 2">Grade 2</option>
                <option value="Grade 3">Grade 3</option>
                <option value="Grade 4">Grade 4</option>
                <option value="Grade 5">Grade 5</option>
                <option value="Grade 6">Grade 6</option>
            </select>

            <label>Parent Name</label>
            <input type="text" name="parent_name" required>

            <label>Phone Number</label>
            <input type="tel" name="phone" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
    <script src="../styles/signup.js"></script>
</body>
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="../styles/signup.css">
</head>
<body>
    <div class="signup-container">
        <h2>Student Registration</h2>
        <form method="POST" action="signup.php">
            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <label>Grade</label>
            <select name="grade" required>
                <option value="">Select Grade</option>
                <option value="Grade 1">Grade 1</option>
                <option value="Grade 2">Grade 2</option>
                <option value="Grade 3">Grade 3</option>
                <option value="Grade 4">Grade 4</option>
                <option value="Grade 5">Grade 5</option>
                <option value="Grade 6">Grade 6</option>
            </select>

            <label>Parent Name</label>
            <input type="text" name="parent_name" required>

            <label>Phone Number</label>
            <input type="tel" name="phone" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
    <script src="../styles/signup.js"></script>
</body>
</html>