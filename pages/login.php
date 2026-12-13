<?php
session_start();

// لو الطالب مسجل دخول بالفعل، ودّيه على home.php مباشرة
if (isset($_SESSION["student_id"])) {
    header("Location: home.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "school-db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_msg = "";
$success_msg = "";

// لو جاي من صفحة signup.php بعد تسجيل حساب جديد
if (isset($_GET["registered"]) && $_GET["registered"] == "1") {
    $success_msg = "Account created successfully! Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error_msg = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, student_name, grade, email, password FROM students WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            // التحقق من الباسورد المتشفر
            if (password_verify($password, $user["password"])) {
                session_regenerate_id(true);
                $_SESSION["student_id"] = $user["id"];
                $_SESSION["student_name"] = $user["student_name"];
                $_SESSION["student_grade"] = $user["grade"];
                $_SESSION["student_email"] = $user["email"];

                header("Location: home.php");
                exit;
            } else {
                $error_msg = "Incorrect password. Please try again.";
            }
        } else {
            $error_msg = "No account found with this email.";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - TechAcademy</title>
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="stylesheet" href="../styles/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Student Login</h2>

        <?php if ($success_msg !== ""): ?>
            <p class="success-msg"><?php echo htmlspecialchars($success_msg); ?></p>
        <?php endif; ?>

        <?php if ($error_msg !== ""): ?>
            <p class="error-msg"><?php echo htmlspecialchars($error_msg); ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        <p><a href="home.php">Back to Home</a></p>
    </div>
</body>
</html>