<?php
session_start();

// This page uses the same database as the existing Sign Up page.
$conn = new mysqli("localhost", "root", "", "school-db");
if ($conn->connect_error) {
    die("Database connection failed. Please check the database settings.");
}
$conn->set_charset("utf8mb4");

// The Sign In page should set one of these session values after successful login.
$studentEmail = $_SESSION["student_email"] ?? $_SESSION["email"] ?? "";
$message = "";
$messageType = "";

// Handle a student's request to register for a course.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["course_id"])) {
    if ($studentEmail === "") {
        header("Location: login.php");
        exit;
    }

    $courseId = filter_input(INPUT_POST, "course_id", FILTER_VALIDATE_INT);
    $csrfToken = $_POST["csrf_token"] ?? "";

    if (!isset($_SESSION["courses_csrf"]) || !hash_equals($_SESSION["courses_csrf"], $csrfToken)) {
        $message = "Your request could not be verified. Please refresh the page and try again.";
        $messageType = "error";
    } elseif (!$courseId) {
        $message = "Invalid course selection.";
        $messageType = "error";
    } else {
        // Confirm that the email belongs to a registered student.
        $studentCheck = $conn->prepare("SELECT email FROM students WHERE email = ? LIMIT 1");
        $studentCheck->bind_param("s", $studentEmail);
        $studentCheck->execute();
        $studentResult = $studentCheck->get_result();

        if ($studentResult->num_rows === 0) {
            $message = "Your student account was not found. Please sign in again.";
            $messageType = "error";
        } else {
            // A new request starts as pending. An administrator can approve it later.
            $insert = $conn->prepare(
                "INSERT INTO enrollments (student_email, course_id, status)
                 VALUES (?, ?, 'pending')
                 ON DUPLICATE KEY UPDATE status = IF(status = 'rejected', 'pending', status)"
            );
            $insert->bind_param("si", $studentEmail, $courseId);

            if ($insert->execute()) {
                $message = "Your registration request has been submitted. It is waiting for approval.";
                $messageType = "success";
            } else {
                $message = "We could not submit your request. Please try again.";
                $messageType = "error";
            }
            $insert->close();
        }
        $studentCheck->close();
    }
}

if (empty($_SESSION["courses_csrf"])) {
    $_SESSION["courses_csrf"] = bin2hex(random_bytes(32));
}

// Load all courses and the current student's registration status, if signed in.
$sql = "SELECT c.course_id, c.course_name, c.teacher_name, c.price,
               c.description, c.image, e.status AS enrollment_status
        FROM courses AS c
        LEFT JOIN enrollments AS e
          ON e.course_id = c.course_id AND e.student_email = ?
        ORDER BY c.course_id";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $studentEmail);
$stmt->execute();
$courses = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Courses</title>
    <link rel="stylesheet" href="../styles/courses.css">
</head>
<body>
    <div class="home-btn">
        <a href="home.php" class="home-link">Home</a>
    </div>

    <header class="page-header">
        <h1>Our Courses</h1>
        <p class="head">Explore our courses and start learning new skills.</p>
    </header>

    <?php if ($message !== ""): ?>
        <p class="message <?php echo htmlspecialchars($messageType); ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($studentEmail === ""): ?>
        <p class="login-note">Please <a href="login.php">sign in</a> to request access to a course.</p>
    <?php endif; ?>

    <main class="courses-container">
        <?php if ($courses->num_rows > 0): ?>
            <?php while ($course = $courses->fetch_assoc()): ?>
                <?php
                    $status = $course["enrollment_status"] ?? "not_registered";
                    $isApproved = ($status === "approved");
                    $imagePath = "../" . ltrim($course["image"], "/");
                ?>
                <article class="course-card">
                    <img src="<?php echo htmlspecialchars($imagePath); ?>"
                         alt="<?php echo htmlspecialchars($course["course_name"]); ?>">
                    <h2><?php echo htmlspecialchars($course["course_name"]); ?></h2>
                    <p><strong>Teacher:</strong> <?php echo htmlspecialchars($course["teacher_name"]); ?></p>
                    <p><strong>Price:</strong> <?php echo number_format((float)$course["price"], 2); ?> EGP</p>
                    <p class="course-description"><strong>Learn:</strong> <?php echo htmlspecialchars($course["description"]); ?></p>

                    <?php if ($isApproved): ?>
                        <p class="status approved">Your access is approved.</p>
                        <button class="course-button" type="button" disabled>Enrolled</button>
                    <?php elseif ($status === "pending"): ?>
                        <p class="status pending">Your request is waiting for approval.</p>
                        <button class="course-button" type="button" disabled>Pending Approval</button>
                    <?php elseif ($status === "rejected"): ?>
                        <p class="status rejected">Your previous request was not approved.</p>
                        <form method="POST" class="register-form">
                            <input type="hidden" name="course_id" value="<?php echo (int)$course["course_id"]; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["courses_csrf"]); ?>">
                            <button class="course-button" type="submit">Request Again</button>
                        </form>
                    <?php else: ?>
                        <form method="POST" class="register-form">
                            <input type="hidden" name="course_id" value="<?php echo (int)$course["course_id"]; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["courses_csrf"]); ?>">
                            <button class="course-button" type="submit">Register Now</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">No courses are available yet.</p>
        <?php endif; ?>
    </main>

    <script src="../scripts/courses.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
