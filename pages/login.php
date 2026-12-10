<?php
// signup.php - School Registration
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Registration - Sign Up</title>
    <link rel="stylesheet" href="../styles/signup.css">
</head>
<body>

    <h1>School Registration</h1>
    <p>Create your student account</p>

    <form action="signup.php" method="POST">
        <label>Student Name</label>
        <input type="text" name="student_name" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Grade / Course</label>
        <select name="grade" required>
            <option value="">Choose Grade</option>
            <option value="Grade 1">Grade 1</option>
            <option value="Grade 2">Grade 2</option>
            <option value="Grade 3">Grade 3</option>
            <option value="Grade 4">Grade 4</option>
            <option value="Grade 5">Grade 5</option>
            <option value="Grade 6">Grade 6</option>
        </select>

        <label>Parent Name</label>
        <input type="text" name="parent_name" required>

        <label>Phone</label>
        <input type="tel" name="phone" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>

    <script src="../styles/signup.js"></script>
</body>
</html>