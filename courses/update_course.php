<?php

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] != "admin") {
    die("Access Denied");
}

include("../db.php");


// Receive form data
$id = $_POST['id'] ?? '';
$course_code = trim($_POST['course_code'] ?? '');
$course_name = trim($_POST['course_name'] ?? '');


// Function to display a styled message
function showMessage($title, $message, $type = "success")
{
    $icon = ($type === "success") ? "✓" : "⚠";
    $iconClass = ($type === "success") ? "success-icon" : "error-icon";
    $titleClass = ($type === "success") ? "success-title" : "error-title";
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>

        <meta charset="UTF-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <title>
            <?php echo htmlspecialchars($title); ?>
            - Online Exam Registration System
        </title>
<link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">
        <style>

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {

                font-family: Arial, Helvetica, sans-serif;

                background: #f4f8fc;

                min-height: 100vh;

                display: flex;

                align-items: center;

                justify-content: center;

                padding: 20px;

            }

            .message-card {

                width: 100%;

                max-width: 520px;

                background: #ffffff;

                padding: 42px;

                border-radius: 12px;

                text-align: center;

                border: 1px solid #dce5ef;

                box-shadow:
                    0 8px 25px rgba(0, 0, 0, 0.08);

            }

            .icon {

                width: 75px;

                height: 75px;

                margin: 0 auto 20px;

                border-radius: 50%;

                display: flex;

                align-items: center;

                justify-content: center;

                font-size: 35px;

                font-weight: bold;

            }

            .success-icon {

                background: #e9f8ef;

                color: #23834b;

            }

            .error-icon {

                background: #fdeaea;

                color: #a33a3a;

            }

            h2 {

                margin-bottom: 12px;

                font-size: 24px;

            }

            .success-title {

                color: #23834b;

            }

            .error-title {

                color: #a33a3a;

            }

            p {

                color: #718096;

                font-size: 14px;

                line-height: 1.6;

                margin-bottom: 28px;

            }

            .button {

                display: inline-block;

                padding: 13px 22px;

                background: #0b3d91;

                color: white;

                text-decoration: none;

                border-radius: 7px;

                font-size: 14px;

                font-weight: bold;

                transition: 0.2s;

            }

            .button:hover {

                background: #082f72;

            }

        </style>

    </head>

    <body>

        <div class="message-card">

            <div class="icon <?php echo $iconClass; ?>">

                <?php echo $icon; ?>

            </div>

            <h2 class="<?php echo $titleClass; ?>">

                <?php echo htmlspecialchars($title); ?>

            </h2>

            <p>

                <?php echo htmlspecialchars($message); ?>

            </p>

            <a
                href="view_courses.php"
                class="button"
            >
                ← Back to Courses
            </a>

        </div>

    </body>

    </html>

    <?php
    exit();
}


// Validate ID
if (!is_numeric($id)) {

    showMessage(
        "Invalid Course ID",
        "The course ID provided is invalid. Please return to the course list and try again.",
        "error"
    );

}

$id = (int) $id;


// Validate fields
if (empty($course_code)) {

    showMessage(
        "Course Code Required",
        "Please provide a course code before updating the course.",
        "error"
    );

}

if (empty($course_name)) {

    showMessage(
        "Course Name Required",
        "Please provide a course name before updating the course.",
        "error"
    );

}


// Check if another course already uses this code
$stmt = $conn->prepare(
    "SELECT id
     FROM courses
     WHERE course_code = ?
     AND id != ?"
);

$stmt->bind_param(
    "si",
    $course_code,
    $id
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $stmt->close();
    $conn->close();

    showMessage(
        "Course Code Already Exists",
        "Another course already uses the course code \"" . $course_code . "\". Please choose a different course code.",
        "error"
    );

}

$stmt->close();


// Update course
$stmt = $conn->prepare(
    "UPDATE courses
     SET course_code = ?, course_name = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "ssi",
    $course_code,
    $course_name,
    $id
);


if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {

        $stmt->close();
        $conn->close();

        showMessage(
            "Course Updated Successfully",
            "The course \"" . $course_name . "\" has been successfully updated in the examination system.",
            "success"
        );

    } else {

        $stmt->close();
        $conn->close();

        showMessage(
            "No Changes Made",
            "The course information was not changed. The values entered may be the same as the existing information.",
            "error"
        );

    }

} else {

    $error = $stmt->error;

    $stmt->close();
    $conn->close();

    showMessage(
        "Course Update Failed",
        "An error occurred while updating the course. Please try again.",
        "error"
    );

}

?>