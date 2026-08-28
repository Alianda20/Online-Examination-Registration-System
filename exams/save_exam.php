<?php

session_start();

// ======================================================
// 1. CHECK LOGIN
// ======================================================

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}


// ======================================================
// 2. ONLY ADMIN CAN CREATE EXAMS
// ======================================================

if ($_SESSION['role'] !== "admin") {
    die("Access Denied. Only administrators can create exams.");
}


// ======================================================
// 3. CONNECT TO DATABASE
// ======================================================

include("../db.php");


// ======================================================
// 4. CHECK FORM SUBMISSION
// ======================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add_exam.php");
    exit();
}


// ======================================================
// 5. RECEIVE FORM DATA
// ======================================================

$exam_code = trim($_POST['exam_code'] ?? '');
$exam_name = trim($_POST['exam_name'] ?? '');
$course_id = (int)($_POST['course_id'] ?? 0);
$exam_date = trim($_POST['exam_date'] ?? '');
$venue = trim($_POST['venue'] ?? '');
$registration_deadline = trim($_POST['registration_deadline'] ?? '');


// ======================================================
// 6. VALIDATE FORM DATA
// ======================================================

if ($exam_code === '') {
    die("Exam code is required.");
}

if ($exam_name === '') {
    die("Exam name is required.");
}

if ($course_id <= 0) {
    die("Please select a course.");
}

if ($exam_date === '') {
    die("Exam date is required.");
}

if ($venue === '') {
    die("Exam venue is required.");
}

if ($registration_deadline === '') {
    die("Registration deadline is required.");
}


// ======================================================
// 7. CHECK FOR DUPLICATE EXAM CODE
// ======================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM exams
     WHERE exam_code = ?"
);

$stmt->bind_param("s", $exam_code);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();
    $conn->close();

    die("An examination with this exam code already exists.");
}

$stmt->close();


// ======================================================
// 8. CHECK THAT COURSE EXISTS
// ======================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM courses
     WHERE id = ?"
);

$stmt->bind_param("i", $course_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    $stmt->close();
    $conn->close();

    die("Selected course does not exist.");
}

$stmt->close();


// ======================================================
// 9. INSERT EXAMINATION
// ======================================================

$stmt = $conn->prepare(
    "INSERT INTO exams
    (
        exam_code,
        exam_name,
        course_id,
        exam_date,
        venue,
        registration_deadline
    )
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssisss",
    $exam_code,
    $exam_name,
    $course_id,
    $exam_date,
    $venue,
    $registration_deadline
);


// ======================================================
// 10. SAVE EXAMINATION
// ======================================================

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    header("Location: view_exams.php");
    exit();

} else {

    echo "<h2>Failed to Create Examination</h2>";

    echo "<p>Error: "
        . htmlspecialchars($stmt->error)
        . "</p>";

    echo "<br>";

    echo "<a href='add_exam.php'>Back to Create Examination</a>";
}


$stmt->close();
$conn->close();

?>