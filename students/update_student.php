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
// 2. ONLY ADMIN CAN UPDATE STUDENTS
// ======================================================

if ($_SESSION['role'] !== 'admin') {

    die(
        "Access Denied. Only administrators can update students."
    );

}


include("../db.php");


// ======================================================
// 3. RECEIVE FORM DATA
// ======================================================

$id = isset($_POST['id'])
    ? (int)$_POST['id']
    : 0;

$reg_no = trim($_POST['reg_no'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$course = trim($_POST['course'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');


// ======================================================
// 4. VALIDATE ID
// ======================================================

if ($id <= 0) {

    die("Invalid student ID.");

}


// ======================================================
// 5. VALIDATE REQUIRED FIELDS
// ======================================================

if (
    empty($reg_no) ||
    empty($full_name) ||
    empty($course) ||
    empty($gender) ||
    empty($phone) ||
    empty($email)
) {

    die("All fields are required.");

}


// ======================================================
// 6. VALIDATE EMAIL
// ======================================================

if (!filter_var(
    $email,
    FILTER_VALIDATE_EMAIL
)) {

    die(
        "Please enter a valid email address."
    );

}


// ======================================================
// 7. VALIDATE PHONE
// ======================================================

if (!preg_match(
    '/^[0-9]{10}$/',
    $phone
)) {

    die(
        "Phone number must contain exactly 10 digits."
    );

}


// ======================================================
// 8. VALIDATE COURSE DYNAMICALLY
// ======================================================

$course_stmt = $conn->prepare(
    "SELECT id
     FROM courses
     WHERE course_name = ?"
);


if (!$course_stmt) {

    die(
        "Unable to validate the selected course."
    );

}


$course_stmt->bind_param(
    "s",
    $course
);


$course_stmt->execute();


$course_result =
    $course_stmt->get_result();


if ($course_result->num_rows === 0) {

    $course_stmt->close();

    die(
        "Please select a valid course."
    );

}


$course_stmt->close();


// ======================================================
// 9. CHECK DUPLICATE REGISTRATION NUMBER OR EMAIL
// ======================================================

$stmt = $conn->prepare(
    "SELECT
        id,
        reg_no,
        email
     FROM students
     WHERE
        (reg_no = ? OR email = ?)
        AND id != ?"
);


if (!$stmt) {

    die(
        "Unable to check existing student records."
    );

}


$stmt->bind_param(
    "ssi",
    $reg_no,
    $email,
    $id
);


$stmt->execute();


$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $existing_student =
        $result->fetch_assoc();

    $stmt->close();


    if (
        strcasecmp(
            $existing_student['reg_no'],
            $reg_no
        ) === 0
    ) {

        die(
            "Registration number already belongs "
            . "to another student."
        );

    }


    if (
        strcasecmp(
            $existing_student['email'],
            $email
        ) === 0
    ) {

        die(
            "Email address already belongs "
            . "to another student."
        );

    }


    die(
        "Another student already has these details."
    );

}


$stmt->close();


// ======================================================
// 10. UPDATE STUDENT
// ======================================================

$stmt = $conn->prepare(
    "UPDATE students
     SET
        reg_no = ?,
        full_name = ?,
        course = ?,
        gender = ?,
        phone = ?,
        email = ?
     WHERE id = ?"
);


if (!$stmt) {

    die(
        "Unable to prepare student update."
    );

}


$stmt->bind_param(
    "ssssssi",
    $reg_no,
    $full_name,
    $course,
    $gender,
    $phone,
    $email,
    $id
);


// ======================================================
// 11. EXECUTE UPDATE
// ======================================================

if ($stmt->execute()) {


    // ==================================================
    // 12. ACTIVITY LOGGING
    // ==================================================

    $user_id = $_SESSION['user_id'];

    $activity =
        "Edited Student: "
        . $reg_no;

    $date = date("Y-m-d");

    $time = date("H:i:s");


    $log_stmt = $conn->prepare(
        "INSERT INTO logs
        (user_id, activity, date, time)
        VALUES (?, ?, ?, ?)"
    );


    if ($log_stmt) {

        $log_stmt->bind_param(
            "isss",
            $user_id,
            $activity,
            $date,
            $time
        );

        $log_stmt->execute();

        $log_stmt->close();

    }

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
        Student Updated - Online Exam Registration System
    </title>
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        .message-page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px 20px;

            background: #f4f7fb;
        }


        .message-card {

            width: 100%;

            max-width: 700px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(0,0,0,0.08);
        }


        .success-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #e8f8f4;

            color: #198754;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;

            font-weight: bold;
        }


        .message-card h1 {

            color: #123b70;

            font-size: 28px;

            margin: 0 0 10px;
        }


        .message-card > p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;
        }


        .student-details {

            background: #f7faff;

            border: 1px solid #e1e8f0;

            border-radius: 8px;

            padding: 20px;

            margin: 25px 0;

            text-align: left;
        }


        .student-details p {

            margin: 10px 0;

            color: #53677d;

            font-size: 14px;
        }


        .student-details strong {

            color: #123b70;
        }


        .action-buttons {

            display: flex;

            justify-content: center;

            gap: 12px;

            flex-wrap: wrap;

            margin-top: 25px;
        }


        .action-button {

            display: inline-block;

            padding: 12px 20px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;
        }


        .primary-button {

            background: #0b3d91;

            color: white;
        }


        .primary-button:hover {

            background: #082b66;
        }


        .secondary-button {

            background: #e8f1ff;

            color: #0b3d91;
        }


        .secondary-button:hover {

            background: #dbe9ff;
        }


        @media (max-width: 600px) {

            .message-card {

                padding: 30px 20px;
            }


            .action-buttons {

                flex-direction: column;
            }


            .action-button {

                width: 100%;

                box-sizing: border-box;

                text-align: center;
            }

        }

    </style>

</head>


<body>


<div class="message-page">


    <div class="message-card">


        <div class="success-icon">
            ✓
        </div>


        <h1>
            Student Updated Successfully!
        </h1>


        <p>
            The student's information has been
            updated successfully.
        </p>


        <div class="student-details">


            <p>

                <strong>
                    Registration Number:
                </strong>

                <?php
                echo htmlspecialchars($reg_no);
                ?>

            </p>


            <p>

                <strong>
                    Full Name:
                </strong>

                <?php
                echo htmlspecialchars($full_name);
                ?>

            </p>


            <p>

                <strong>
                    Course:
                </strong>

                <?php
                echo htmlspecialchars($course);
                ?>

            </p>


            <p>

                <strong>
                    Gender:
                </strong>

                <?php
                echo htmlspecialchars($gender);
                ?>

            </p>


            <p>

                <strong>
                    Phone:
                </strong>

                <?php
                echo htmlspecialchars($phone);
                ?>

            </p>


            <p>

                <strong>
                    Email:
                </strong>

                <?php
                echo htmlspecialchars($email);
                ?>

            </p>


        </div>


        <div class="action-buttons">


            <a
                href="view_students.php"
                class="action-button primary-button"
            >
                View Students
            </a>


            <a
                href="edit_student.php?id=<?php
                    echo urlencode($id);
                ?>"
                class="action-button secondary-button"
            >
                Edit Again
            </a>


        </div>


    </div>

</div>


</body>

</html>

<?php

} else {

    $error_message = $stmt->error;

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
        Update Failed
    </title>

    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        .message-page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px 20px;

            background: #f4f7fb;
        }


        .message-card {

            width: 100%;

            max-width: 650px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(0,0,0,0.08);
        }


        .error-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fdebec;

            color: #dc3545;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;

            font-weight: bold;
        }


        .message-card h1 {

            color: #123b70;

            font-size: 27px;

            margin-bottom: 15px;
        }


        .error-message {

            background: #fff5f5;

            border: 1px solid #f1caca;

            border-radius: 7px;

            padding: 16px;

            color: #842029;

            margin: 20px 0 25px;

            font-size: 14px;

            line-height: 1.5;
        }


        .back-button {

            display: inline-block;

            padding: 12px 24px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;
        }


        .back-button:hover {

            background: #082b66;
        }


        @media (max-width: 600px) {

            .message-card {

                padding: 30px 20px;
            }


            .back-button {

                width: 100%;

                box-sizing: border-box;
            }

        }

    </style>

</head>


<body>


<div class="message-page">


    <div class="message-card">


        <div class="error-icon">
            !
        </div>


        <h1>
            Update Failed
        </h1>


        <div class="error-message">

            <?php
            echo htmlspecialchars(
                $error_message
            );
            ?>

        </div>


        <a
            href="view_students.php"
            class="back-button"
        >
            ← Back to Students
        </a>


    </div>

</div>


</body>

</html>

<?php

}


$stmt->close();

$conn->close();

?>
