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

// Check if ID was provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid course ID.");
}

$id = (int) $_GET['id'];

// Retrieve course
$stmt = $conn->prepare(
    "SELECT id, course_code, course_name
     FROM courses
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Course not found.");
}

$course = $result->fetch_assoc();

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Edit Course - Online Exam Registration System</title>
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

            color: #263238;

        }

        /* Main page area */

        .page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px 20px;

        }

        /* Form card */

        .card {

            width: 100%;

            max-width: 550px;

            background: #ffffff;

            padding: 40px;

            border-radius: 12px;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.08);

        }

        /* Heading */

        .card h1 {

            text-align: center;

            color: #0b3d91;

            font-size: 25px;

            margin-bottom: 8px;

        }

        .card .subtitle {

            text-align: center;

            color: #718096;

            font-size: 14px;

            margin-bottom: 30px;

        }

        /* Form groups */

        .form-group {

            margin-bottom: 22px;

        }

        .form-group label {

            display: block;

            font-size: 14px;

            font-weight: bold;

            color: #374151;

            margin-bottom: 8px;

        }

        /* Inputs */

        .form-group input {

            width: 100%;

            padding: 13px 14px;

            border: 1px solid #cbd5e1;

            border-radius: 7px;

            font-size: 14px;

            outline: none;

            transition: 0.2s;

        }

        .form-group input:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px rgba(11, 61, 145, 0.10);

        }

        /* Course ID */

        .course-id {

            background: #f1f5f9;

            color: #64748b;

            cursor: not-allowed;

        }

        /* Buttons */

        .button-group {

            display: flex;

            gap: 12px;

            margin-top: 28px;

        }

        .button {

            flex: 1;

            padding: 13px 18px;

            border-radius: 7px;

            text-decoration: none;

            text-align: center;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            border: none;

            transition: 0.2s;

        }

        .update-button {

            background: #0b3d91;

            color: white;

        }

        .update-button:hover {

            background: #082f72;

        }

        .back-button {

            background: #e2e8f0;

            color: #334155;

        }

        .back-button:hover {

            background: #cbd5e1;

        }

        /* Small information box */

        .info {

            background: #eef5ff;

            border-left: 4px solid #0b3d91;

            padding: 12px 14px;

            margin-bottom: 25px;

            border-radius: 5px;

            color: #475569;

            font-size: 13px;

            line-height: 1.5;

        }

        /* Mobile */

        @media (max-width: 600px) {

            .card {

                padding: 28px 22px;

            }

            .button-group {

                flex-direction: column;

            }

        }

    </style>

</head>

<body>

<div class="page">

    <div class="card">

        <h1>
            Edit Course
        </h1>

        <p class="subtitle">
            Update the course information below.
        </p>


        <div class="info">

            You are editing an existing course.
            Make the necessary changes and click
            <strong>Update Course</strong> to save them.

        </div>


        <form
            action="update_course.php"
            method="POST"
        >

            <!-- Course ID -->

            <div class="form-group">

                <label for="id">
                    Course ID
                </label>

                <input
                    type="text"
                    id="id"
                    class="course-id"
                    value="<?php echo htmlspecialchars($course['id']); ?>"
                    readonly
                >

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars($course['id']); ?>"
                >

            </div>


            <!-- Course Code -->

            <div class="form-group">

                <label for="course_code">
                    Course Code
                </label>

                <input
                    type="text"
                    id="course_code"
                    name="course_code"
                    value="<?php echo htmlspecialchars($course['course_code']); ?>"
                    placeholder="e.g. BIT101"
                    required
                >

            </div>


            <!-- Course Name -->

            <div class="form-group">

                <label for="course_name">
                    Course Name
                </label>

                <input
                    type="text"
                    id="course_name"
                    name="course_name"
                    value="<?php echo htmlspecialchars($course['course_name']); ?>"
                    placeholder="e.g. Web Development"
                    required
                >

            </div>


            <!-- Buttons -->

            <div class="button-group">

                <a
                    href="view_courses.php"
                    class="button back-button"
                >
                    ← Back to Courses
                </a>

                <button
                    type="submit"
                    class="button update-button"
                >
                    Update Course
                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>

<?php

$conn->close();

?>