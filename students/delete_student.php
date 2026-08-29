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
// 2. ONLY ADMIN CAN DELETE STUDENTS
// ======================================================

if ($_SESSION['role'] !== 'admin') {

    die(
        "Access Denied. Only administrators can delete students."
    );

}


include("../db.php");


// ======================================================
// 3. GET STUDENT ID
// ======================================================

$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;


if ($id <= 0) {

    die("Invalid student ID.");

}


// ======================================================
// 4. GET STUDENT INFORMATION
// ======================================================

$stmt = $conn->prepare(
    "SELECT
        reg_no,
        full_name,
        email,
        course,
        photo
     FROM students
     WHERE id = ?"
);


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


$result = $stmt->get_result();


if ($result->num_rows === 0) {

    $stmt->close();

    $conn->close();

    die("Student not found.");

}


$student = $result->fetch_assoc();


$stmt->close();


// ======================================================
// 5. DELETE STUDENT
// ======================================================

$stmt = $conn->prepare(
    "DELETE FROM students
     WHERE id = ?"
);


$stmt->bind_param(
    "i",
    $id
);


if ($stmt->execute()) {


    // ==================================================
    // 6. DELETE STUDENT PHOTO
    // ==================================================

    if (!empty($student['photo'])) {

        $photo_path =
            "../uploads/"
            . $student['photo'];


        if (file_exists($photo_path)) {

            unlink($photo_path);

        }

    }


    // ==================================================
    // 7. RECORD ACTIVITY
    // ==================================================

    $user_id =
        $_SESSION['user_id'];


    $activity =
        "Deleted Student: "
        . $student['reg_no'];


    $date =
        date("Y-m-d");


    $time =
        date("H:i:s");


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
        Student Deleted - Online Exam Registration System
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

            max-width: 650px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(0,0,0,0.08);
        }


        .delete-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fdebec;

            color: #dc3545;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 36px;

            font-weight: bold;
        }


        .message-card h1 {

            color: #123b70;

            font-size: 27px;

            margin: 0 0 12px;
        }


        .message-card > p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 25px;
        }


        .student-details {

            background: #f7faff;

            border: 1px solid #e1e8f0;

            border-radius: 8px;

            padding: 20px;

            margin-bottom: 25px;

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


        <div class="delete-icon">
            ✓
        </div>


        <h1>
            Student Deleted Successfully
        </h1>


        <p>
            The student has been removed from
            the system successfully.
        </p>


        <div class="student-details">


            <p>

                <strong>
                    Registration Number:
                </strong>

                <?php
                echo htmlspecialchars(
                    $student['reg_no']
                );
                ?>

            </p>


            <p>

                <strong>
                    Full Name:
                </strong>

                <?php
                echo htmlspecialchars(
                    $student['full_name']
                );
                ?>

            </p>


            <p>

                <strong>
                    Email:
                </strong>

                <?php
                echo htmlspecialchars(
                    $student['email']
                );
                ?>

            </p>


            <p>

                <strong>
                    Course:
                </strong>

                <?php
                echo htmlspecialchars(
                    $student['course']
                );
                ?>

            </p>


        </div>


        <a
            href="view_students.php"
            class="back-button"
        >
            ← Back to Student List
        </a>


    </div>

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
        Delete Failed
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

    </style>

</head>


<body>


<div class="message-page">


    <div class="message-card">


        <div class="error-icon">
            !
        </div>


        <h1>
            Delete Failed
        </h1>


        <div class="error-message">

            <?php

            echo htmlspecialchars(
                $stmt->error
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
