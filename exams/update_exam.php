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
// 2. ONLY ADMIN CAN UPDATE EXAMS
// ======================================================

if ($_SESSION['role'] != "admin") {
    die("Access Denied");
}


// ======================================================
// 3. CONNECT TO DATABASE
// ======================================================

include("../db.php");


// ======================================================
// 4. CHECK FORM SUBMISSION
// ======================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: view_exams.php");
    exit();
}


// ======================================================
// 5. RECEIVE FORM DATA
// ======================================================

$id = $_POST['id'] ?? '';
$exam_code = trim($_POST['exam_code'] ?? '');
$exam_name = trim($_POST['exam_name'] ?? '');
$course_id = (int)($_POST['course_id'] ?? 0);
$exam_date = $_POST['exam_date'] ?? '';
$venue = trim($_POST['venue'] ?? '');
$registration_deadline = $_POST['registration_deadline'] ?? '';


// ======================================================
// 6. VALIDATE DATA
// ======================================================

if (!is_numeric($id) || (int)$id <= 0) {
    die("Invalid examination ID.");
}

$id = (int)$id;

if (empty($exam_code)) {
    die("Exam code is required.");
}

if (empty($exam_name)) {
    die("Exam name is required.");
}

if ($course_id <= 0) {
    die("Please select a course.");
}

if (empty($exam_date)) {
    die("Exam date is required.");
}

if (empty($venue)) {
    die("Exam venue is required.");
}

if (empty($registration_deadline)) {
    die("Registration deadline is required.");
}


// ======================================================
// 7. CHECK THAT THE EXAM EXISTS
// ======================================================

$stmt = $conn->prepare(
    "SELECT id FROM exams WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    $stmt->close();
    $conn->close();

    die("Examination not found.");
}

$stmt->close();


// ======================================================
// 8. CHECK FOR DUPLICATE EXAM CODE
// ======================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM exams
     WHERE exam_code = ?
     AND id != ?"
);

$stmt->bind_param(
    "si",
    $exam_code,
    $id
);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();
    $conn->close();

    die("Another examination already uses this exam code.");
}

$stmt->close();


// ======================================================
// 9. CHECK THAT COURSE EXISTS
// ======================================================

$stmt = $conn->prepare(
    "SELECT id FROM courses WHERE id = ?"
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
// 10. UPDATE EXAMINATION
// ======================================================

$sql = "UPDATE exams
        SET exam_code = ?,
            exam_name = ?,
            course_id = ?,
            exam_date = ?,
            venue = ?,
            registration_deadline = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssisssi",
    $exam_code,
    $exam_name,
    $course_id,
    $exam_date,
    $venue,
    $registration_deadline,
    $id
);


// ======================================================
// 11. EXECUTE UPDATE
// ======================================================

if ($stmt->execute()) {

    $success = true;

} else {

    $success = false;
    $error_message = $stmt->error;

}


// ======================================================
// 12. CLOSE CONNECTION
// ======================================================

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
        <?php echo $success
            ? "Examination Updated"
            : "Update Failed"; ?>
    </title>
<link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <style>

        /* =========================================
           RESET
        ========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =========================================
           BODY
        ========================================= */

        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            color: #17365d;

            display: flex;

            flex-direction: column;

        }


        /* =========================================
           HEADER
        ========================================= */

        .header {

            width: 100%;

            background: linear-gradient(
                135deg,
                #0b3d91,
                #082b66
            );

            color: white;

            padding: 18px 40px;

            display: flex;

            align-items: center;

            gap: 12px;

            box-shadow:
                0 3px 10px rgba(0, 0, 0, 0.15);

        }


        .header-logo {

            font-size: 25px;

        }


        .header-title {

            font-size: 20px;

            font-weight: bold;

            letter-spacing: 0.5px;

        }


        /* =========================================
           MAIN
        ========================================= */

        .main {

            flex: 1;

            display: flex;

            justify-content: center;

            align-items: flex-start;

            padding: 70px 20px;

        }


        /* =========================================
           MESSAGE CARD
        ========================================= */

        .message-card {

            width: 100%;

            max-width: 600px;

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);

        }


        /* =========================================
           SUCCESS ICON
        ========================================= */

        .success-icon {

            width: 65px;

            height: 65px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #e8f8f4;

            color: #198754;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

            font-weight: bold;

        }


        /* =========================================
           ERROR ICON
        ========================================= */

        .error-icon {

            width: 65px;

            height: 65px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fdeaea;

            color: #dc3545;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

            font-weight: bold;

        }


        /* =========================================
           TITLES
        ========================================= */

        .message-card h1 {

            font-size: 27px;

            margin-bottom: 12px;

            color: #123b70;

        }


        .message-card p {

            color: #718096;

            font-size: 14px;

            line-height: 1.6;

            margin-bottom: 10px;

        }


        /* =========================================
           EXAM DETAILS
        ========================================= */

        .exam-details {

            background: #f4f8fc;

            border: 1px solid #dce5ef;

            border-radius: 8px;

            padding: 18px;

            margin: 25px 0;

            text-align: left;

        }


        .detail-row {

            display: flex;

            justify-content: space-between;

            gap: 20px;

            padding: 8px 0;

            border-bottom: 1px solid #e2e8f0;

            font-size: 14px;

        }


        .detail-row:last-child {

            border-bottom: none;

        }


        .detail-label {

            font-weight: bold;

            color: #17365d;

        }


        .detail-value {

            color: #65788e;

            text-align: right;

        }


        /* =========================================
           BUTTONS
        ========================================= */

        .button-row {

            display: flex;

            justify-content: center;

            gap: 12px;

            margin-top: 25px;

        }


        .button {

            display: inline-block;

            padding: 12px 22px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .primary-button {

            background: #0b3d91;

            color: white;

        }


        .primary-button:hover {

            background: #082b66;

            transform: translateY(-2px);

        }


        .secondary-button {

            background: #eef2f7;

            color: #17365d;

        }


        .secondary-button:hover {

            background: #dce5ef;

            transform: translateY(-2px);

        }


        /* =========================================
           FOOTER
        ========================================= */

        .footer {

            text-align: center;

            padding: 17px;

            background: white;

            border-top: 1px solid #e0e6ed;

            color: #718096;

            font-size: 13px;

        }


        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 600px) {

            .header {

                padding: 16px 20px;

            }

            .header-title {

                font-size: 16px;

            }

            .main {

                padding: 35px 15px;

            }

            .message-card {

                padding: 30px 20px;

            }

            .button-row {

                flex-direction: column;

            }

            .button {

                width: 100%;

            }

            .detail-row {

                flex-direction: column;

                gap: 4px;

            }

            .detail-value {

                text-align: left;

            }

        }

    </style>

</head>


<body>


    <!-- =========================================
         HEADER
    ========================================== -->

    <header class="header">

        <div class="header-logo">
            🎓
        </div>

        <div class="header-title">
            ONLINE EXAM REGISTRATION SYSTEM
        </div>

    </header>



    <!-- =========================================
         MAIN
    ========================================== -->

    <main class="main">

        <div class="message-card">


            <?php if ($success) { ?>


                <!-- SUCCESS -->

                <div class="success-icon">
                    ✓
                </div>


                <h1>
                    Examination Updated Successfully!
                </h1>


                <p>
                    The examination details have been
                    successfully updated in the system.
                </p>


                <div class="exam-details">

                    <div class="detail-row">

                        <span class="detail-label">
                            Exam Code
                        </span>

                        <span class="detail-value">
                            <?php echo htmlspecialchars($exam_code); ?>
                        </span>

                    </div>


                    <div class="detail-row">

                        <span class="detail-label">
                            Exam Name
                        </span>

                        <span class="detail-value">
                            <?php echo htmlspecialchars($exam_name); ?>
                        </span>

                    </div>

                </div>


                <div class="button-row">

                    <a
                        href="view_exams.php"
                        class="button primary-button"
                    >
                        View Examinations
                    </a>

                    <a
                        href="add_exam.php"
                        class="button secondary-button"
                    >
                        Create Another Exam
                    </a>

                </div>


            <?php } else { ?>


                <!-- ERROR -->

                <div class="error-icon">
                    !
                </div>


                <h1>
                    Failed to Update Examination
                </h1>


                <p>
                    The examination could not be updated.
                    Please review the error below.
                </p>


                <div class="exam-details">

                    <p>
                        <?php
                        echo htmlspecialchars($error_message);
                        ?>
                    </p>

                </div>


                <div class="button-row">

                    <a
                        href="view_exams.php"
                        class="button primary-button"
                    >
                        Back to Examinations
                    </a>

                </div>


            <?php } ?>


        </div>

    </main>



    <!-- =========================================
         FOOTER
    ========================================== -->

    <footer class="footer">

        © 2026 Online Exam Registration System.
        All Rights Reserved.

    </footer>


</body>

</html>