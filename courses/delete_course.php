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
        Invalid Course - Online Exam Registration System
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

            max-width: 500px;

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

        }

        .button:hover {

            background: #082f72;

        }

    </style>

</head>

<body>

    <div class="message-card">

        <div class="icon">
            ⚠
        </div>

        <h2>
            Invalid Course ID
        </h2>

        <p>
            The course ID provided is invalid.
            Please return to the course list and try again.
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

$id = (int) $_GET['id'];


// Delete the course using a prepared statement
$stmt = $conn->prepare(
    "DELETE FROM courses WHERE id = ?"
);

$stmt->bind_param("i", $id);


if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {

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
        Course Deleted - Online Exam Registration System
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

            padding: 20px;

        }

        .message-card {

            width: 100%;

            max-width: 500px;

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

            line-height: 1.6;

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

        }

        .button:hover {

            background: #082f72;

        }

    </style>

</head>

<body>

    <div class="message-card">

        <div class="icon">
            ✓
        </div>

        <h2>
            Course Deleted Successfully
        </h2>

        <p>
            The selected course has been successfully
            removed from the examination system.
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
        Course Not Found - Online Exam Registration System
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

            padding: 20px;

        }

        .message-card {

            width: 100%;

            max-width: 500px;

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

            background: #fff4e5;

            color: #a66a00;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

        }

        h2 {

            color: #8a5a00;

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

        }

        .button:hover {

            background: #082f72;

        }

    </style>

</head>

<body>

    <div class="message-card">

        <div class="icon">
            ⚠
        </div>

        <h2>
            Course Not Found
        </h2>

        <p>
            The selected course could not be found
            in the system. It may have already been deleted.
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

    }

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
        Delete Error - Online Exam Registration System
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

            padding: 20px;

        }

        .message-card {

            width: 100%;

            max-width: 500px;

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

            line-height: 1.6;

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
            Course Could Not Be Deleted
        </h2>

        <p>
            An error occurred while attempting to delete
            the course. Please try again.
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

}


$stmt->close();

$conn->close();

?>