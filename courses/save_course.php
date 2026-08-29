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
$course_code = trim($_POST['course_code']);
$course_name = trim($_POST['course_name']);


// Validate
if (empty($course_code)) {
    die("Course code is required.");
}

if (empty($course_name)) {
    die("Course name is required.");
}


// Check for duplicate course code
$stmt = $conn->prepare(
    "SELECT id FROM courses WHERE course_code = ?"
);

$stmt->bind_param("s", $course_code);
$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $stmt->close();
    $conn->close();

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
        Course Already Exists - Online Exam Registration System
    </title>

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

            color: #17365d;

            padding: 20px;

        }

        .message-card {

            width: 100%;

            max-width: 520px;

            background: white;

            padding: 40px;

            border-radius: 12px;

            text-align: center;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.08);

        }

        .icon {

            width: 70px;

            height: 70px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fdeaea;

            color: #a33a3a;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

        }

        h2 {

            color: #a33a3a;

            margin-bottom: 12px;

        }

        p {

            color: #718096;

            font-size: 14px;

            margin-bottom: 25px;

        }

        .button {

            display: inline-block;

            padding: 12px 20px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            margin: 5px;

        }

        .button:hover {

            background: #082f72;

        }

        .secondary {

            background: #f1f5f9;

            color: #52677e;

            border: 1px solid #d5dde7;

        }

        .secondary:hover {

            background: #e2e8f0;

        }

    </style>

</head>

<body>

    <div class="message-card">

        <div class="icon">
            ⚠
        </div>

        <h2>
            Course Code Already Exists
        </h2>

        <p>
            The course code
            <strong>
                <?php echo htmlspecialchars($course_code); ?>
            </strong>
            is already registered in the system.
            Please use a different course code.
        </p>

        <a
            href="add_course.php"
            class="button"
        >
            ← Try Again
        </a>

        <a
            href="view_courses.php"
            class="button secondary"
        >
            View Courses
        </a>

    </div>

</body>

</html>

<?php

    exit();
}


$stmt->close();


// Insert course
$stmt = $conn->prepare(
    "INSERT INTO courses (course_code, course_name)
     VALUES (?, ?)"
);

$stmt->bind_param(
    "ss",
    $course_code,
    $course_name
);


// Execute
if ($stmt->execute()) {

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
        Course Added - Online Exam Registration System
    </title>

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

            color: #17365d;

            padding: 20px;

        }

        .message-card {

            width: 100%;

            max-width: 520px;

            background: white;

            padding: 40px;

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

            background: #e9f8ef;

            color: #23834b;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

        }

        h2 {

            color: #23834b;

            margin-bottom: 12px;

        }

        p {

            color: #718096;

            font-size: 14px;

            margin-bottom: 25px;

            line-height: 1.6;

        }

        .course-info {

            background: #f7faff;

            border: 1px solid #dce5ef;

            border-radius: 8px;

            padding: 18px;

            margin-bottom: 25px;

            text-align: left;

        }

        .course-info div {

            margin-bottom: 8px;

            font-size: 14px;

        }

        .course-info div:last-child {

            margin-bottom: 0;

        }

        .course-label {

            color: #718096;

        }

        .course-value {

            color: #17365d;

            font-weight: bold;

        }

        .button {

            display: inline-block;

            padding: 12px 20px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            margin: 5px;

        }

        .button:hover {

            background: #082f72;

        }

        .secondary {

            background: #f1f5f9;

            color: #52677e;

            border: 1px solid #d5dde7;

        }

        .secondary:hover {

            background: #e2e8f0;

        }

    </style>

</head>

<body>

    <div class="message-card">

        <div class="icon">
            ✓
        </div>

        <h2>
            Course Added Successfully
        </h2>

        <p>
            The new course has been successfully
            added to the examination system.
        </p>


        <div class="course-info">

            <div>

                <span class="course-label">
                    Course Code:
                </span>

                <span class="course-value">
                    <?php
                    echo htmlspecialchars($course_code);
                    ?>
                </span>

            </div>


            <div>

                <span class="course-label">
                    Course Name:
                </span>

                <span class="course-value">
                    <?php
                    echo htmlspecialchars($course_name);
                    ?>
                </span>

            </div>

        </div>


        <a
            href="add_course.php"
            class="button"
        >
            + Add Another Course
        </a>


        <a
            href="view_courses.php"
            class="button secondary"
        >
            View Courses
        </a>

    </div>

</body>

</html>

<?php

} else {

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
        Course Error - Online Exam Registration System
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

            background: white;

            padding: 40px;

            border-radius: 12px;

            text-align: center;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.08);

        }

        .icon {

            font-size: 45px;

            margin-bottom: 15px;

        }

        h2 {

            color: #a33a3a;

            margin-bottom: 12px;

        }

        p {

            color: #718096;

            margin-bottom: 25px;

            font-size: 14px;

        }

        .button {

            display: inline-block;

            padding: 12px 20px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

        }

        .button:hover {

            background: #082f72;

        }

    </style>

</head>

<body>

    <div class="message-card">

        <div class="icon">
            ❌
        </div>

        <h2>
            Course Could Not Be Added
        </h2>

        <p>
            An error occurred while saving the course.
            Please try again.
        </p>

        <a
            href="add_course.php"
            class="button"
        >
            ← Back to Add Course
        </a>

    </div>

</body>

</html>

<?php

}


$stmt->close();

$conn->close();

?>