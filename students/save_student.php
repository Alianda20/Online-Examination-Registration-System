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
// 2. ONLY ADMIN CAN ADD STUDENTS
// ======================================================

if ($_SESSION['role'] !== 'admin') {

    die(
        "Access Denied. Only administrators can add students."
    );

}


include("../db.php");


// ======================================================
// 3. RECEIVE FORM DATA
// ======================================================

$reg_no = trim($_POST['reg_no'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$course = trim($_POST['course'] ?? '');
$gender = trim($_POST['gender'] ?? '');


// ======================================================
// 4. VALIDATE REQUIRED FIELDS
// ======================================================

if (
    empty($reg_no) ||
    empty($full_name) ||
    empty($email) ||
    empty($phone) ||
    empty($course) ||
    empty($gender)
) {

    showError(
        "Please fill in all required fields."
    );

}


// ======================================================
// 5. VALIDATE EMAIL
// ======================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    showError(
        "Please enter a valid email address."
    );

}


// ======================================================
// 6. VALIDATE PHONE
// ======================================================

if (!preg_match('/^[0-9]{10}$/', $phone)) {

    showError(
        "Phone number must contain exactly 10 digits."
    );

}


// ======================================================
// 7. VALIDATE COURSE
// ======================================================

$course_stmt = $conn->prepare(
    "SELECT id
     FROM courses
     WHERE course_name = ?"
);

if (!$course_stmt) {

    showError(
        "Unable to validate the selected course."
    );

}

$course_stmt->bind_param(
    "s",
    $course
);

$course_stmt->execute();

$course_result = $course_stmt->get_result();

if ($course_result->num_rows === 0) {

    $course_stmt->close();

    showError(
        "Please select a valid course."
    );

}

$course_stmt->close();


// ======================================================
// 8. CHECK DUPLICATE REGISTRATION NUMBER OR EMAIL
// ======================================================

$stmt = $conn->prepare(
    "SELECT id, reg_no, email
     FROM students
     WHERE reg_no = ?
        OR email = ?"
);

if (!$stmt) {

    showError(
        "Unable to check existing student records."
    );

}

$stmt->bind_param(
    "ss",
    $reg_no,
    $email
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $existing_student = $result->fetch_assoc();

    $stmt->close();

    if (
        strcasecmp(
            $existing_student['reg_no'],
            $reg_no
        ) === 0
    ) {

        showError(
            "Registration number already exists. "
            . "Please use another registration number."
        );

    }


    if (
        strcasecmp(
            $existing_student['email'],
            $email
        ) === 0
    ) {

        showError(
            "Email address already belongs to another student. "
            . "Please use another email address."
        );

    }


    showError(
        "A student with these details already exists."
    );

}


$stmt->close();


// ======================================================
// 9. CHECK PHOTO
// ======================================================

if (
    !isset($_FILES['photo']) ||
    $_FILES['photo']['error'] !== UPLOAD_ERR_OK
) {

    showError(
        "Please upload a student photograph."
    );

}


$photo = $_FILES['photo'];


// ======================================================
// 10. CHECK PHOTO SIZE
// ======================================================

$max_size = 2 * 1024 * 1024;

if ($photo['size'] > $max_size) {

    showError(
        "Photo is too large. Maximum allowed size is 2 MB."
    );

}


// ======================================================
// 11. CHECK PHOTO EXTENSION
// ======================================================

$allowed_types = [
    'jpg',
    'jpeg',
    'png'
];

$extension = strtolower(
    pathinfo(
        $photo['name'],
        PATHINFO_EXTENSION
    )
);


if (!in_array(
    $extension,
    $allowed_types,
    true
)) {

    showError(
        "Invalid photo format. Only JPG, JPEG and PNG "
        . "files are allowed."
    );

}


// ======================================================
// 12. VERIFY ACTUAL IMAGE
// ======================================================

$image_info = getimagesize(
    $photo['tmp_name']
);

if ($image_info === false) {

    showError(
        "The uploaded file is not a valid image."
    );

}


// ======================================================
// 13. CREATE UPLOAD DIRECTORY
// ======================================================

$upload_directory = "../uploads/";


if (!is_dir($upload_directory)) {

    if (!mkdir(
        $upload_directory,
        0755,
        true
    )) {

        showError(
            "Unable to create the uploads directory."
        );

    }

}


// ======================================================
// 14. CREATE UNIQUE FILE NAME
// ======================================================

$new_filename =
    uniqid("student_", true)
    . "."
    . $extension;


$photo_path =
    $upload_directory
    . $new_filename;


// ======================================================
// 15. MOVE PHOTO
// ======================================================

if (!move_uploaded_file(
    $photo['tmp_name'],
    $photo_path
)) {

    showError(
        "Failed to upload the student photograph."
    );

}


// ======================================================
// 16. INSERT STUDENT
// ======================================================

$stmt = $conn->prepare(
    "INSERT INTO students
    (
        reg_no,
        full_name,
        course,
        gender,
        phone,
        email,
        photo
    )
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);


if (!$stmt) {

    if (file_exists($photo_path)) {
        unlink($photo_path);
    }

    showError(
        "Unable to prepare student registration."
    );

}


$stmt->bind_param(
    "sssssss",
    $reg_no,
    $full_name,
    $course,
    $gender,
    $phone,
    $email,
    $new_filename
);


// ======================================================
// 17. SAVE STUDENT
// ======================================================

if ($stmt->execute()) {


    // ==================================================
    // 18. ACTIVITY LOGGING
    // ==================================================

    $user_id = $_SESSION['user_id'];

    $activity =
        "Added Student: "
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
        Student Registered - Online Exam Registration System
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

            margin: 25px 0;

            padding: 20px;

            background: #f7faff;

            border: 1px solid #e1e8f0;

            border-radius: 8px;

            text-align: left;
        }


        .student-details p {

            margin: 10px 0;

            font-size: 14px;

            color: #53677d;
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
            Student Registered Successfully!
        </h1>


        <p>
            The student has been successfully added
            to the system.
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
                    Email:
                </strong>

                <?php
                echo htmlspecialchars($email);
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

        </div>


        <div class="action-buttons">

            <a
                href="add_student.php"
                class="action-button secondary-button"
            >
                Register Another Student
            </a>


            <a
                href="view_students.php"
                class="action-button primary-button"
            >
                View Students
            </a>

        </div>


    </div>

</div>


</body>

</html>

<?php

    exit();

}


// ======================================================
// 19. DATABASE ERROR
// ======================================================

$error_message = $stmt->error;


// Delete uploaded photo
if (file_exists($photo_path)) {

    unlink($photo_path);

}


$stmt->close();

$conn->close();


showError(
    "Error saving student: " . $error_message
);


// ======================================================
// FUNCTION: SHOW ERROR
// ======================================================

function showError($message)
{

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
        Registration Error - Online Exam Registration System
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

            margin: 0 0 15px;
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
            Registration Failed
        </h1>


        <div class="error-message">

            <?php
            echo htmlspecialchars($message);
            ?>

        </div>


        <a
            href="add_student.php"
            class="back-button"
        >
            ← Back to Student Registration
        </a>


    </div>

</div>


</body>

</html>

<?php

    exit();

}

?>

