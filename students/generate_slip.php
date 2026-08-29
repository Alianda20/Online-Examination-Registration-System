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
// 2. ONLY STUDENTS CAN GENERATE EXAMINATION SLIPS
// ======================================================

if ($_SESSION['role'] !== 'student') {
    die("Access Denied. Only students can generate examination slips.");
}


include("../db.php");


// ======================================================
// 3. CHECK REGISTRATION ID
// ======================================================

if (!isset($_GET['id'])) {
    die("Registration ID not provided.");
}

$registration_id = (int) $_GET['id'];


// ======================================================
// 4. GET LOGGED-IN STUDENT EMAIL
// ======================================================

$email = $_SESSION['email'];


// ======================================================
// 5. RETRIEVE REGISTRATION
// ======================================================

$sql = "SELECT
            r.id AS registration_id,
            r.registration_date,
            r.status,

            s.reg_no,
            s.full_name,
            s.email,

            e.exam_code,
            e.exam_name,
            e.exam_date,
            e.venue,

            c.course_code,
            c.course_name

        FROM registrations r

        INNER JOIN students s
            ON r.student_id = s.id

        INNER JOIN exams e
            ON r.exam_id = e.id

        LEFT JOIN courses c
            ON e.course_id = c.id

        WHERE r.id = ?
        AND s.email = ?";


$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "is",
    $registration_id,
    $email
);

$stmt->execute();

$result = $stmt->get_result();


// ======================================================
// 6. CHECK REGISTRATION
// ======================================================

if ($result->num_rows === 0) {

    die("Registration not found.");

}


$registration = $result->fetch_assoc();


// ======================================================
// 7. CHECK APPROVAL STATUS
// ======================================================

if ($registration['status'] !== 'Approved') {

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Examination Slip Unavailable</title>

    <link rel="stylesheet"
          href="../style.css">

    <style>

        /* =========================================
           MESSAGE PAGE
        ========================================= */

        .message-wrapper {

            min-height: 70vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 40px 20px;

        }


        .message-card {

            width: 100%;

            max-width: 600px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 40px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(
                    0,
                    0,
                    0,
                    0.08
                );

        }


        .warning-icon {

            width: 70px;

            height: 70px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fff4e5;

            color: #d97706;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 34px;

            font-weight: bold;

        }


        .message-card h2 {

            margin: 0 0 10px;

            color: #123b70;

            font-size: 25px;

        }


        .message-card p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

        }


        .status-box {

            margin: 25px 0;

            padding: 15px;

            background: #fff8ed;

            border: 1px solid #f4d7a1;

            border-radius: 7px;

            color: #7a4b00;

        }


        .back-button {

            display: inline-block;

            padding: 12px 22px;

            background: #0b3d91;

            color: #ffffff;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .back-button:hover {

            background: #082b66;

            transform: translateY(-1px);

        }


        @media (max-width: 600px) {

            .message-card {

                padding: 30px 20px;

            }

        }

    </style>

</head>


<body>


<?php include("../menu.php"); ?>


<div class="message-wrapper">

    <div class="message-card">


        <div class="warning-icon">
            !
        </div>


        <h2>
            Examination Slip Not Available
        </h2>


        <p>
            Your examination registration has not
            been approved yet.
        </p>


        <div class="status-box">

            Current Registration Status:

            <strong>
                <?php
                echo htmlspecialchars(
                    $registration['status']
                );
                ?>
            </strong>

        </div>


        <a
            href="my_registrations.php"
            class="back-button"
        >
            ← Back to My Registrations
        </a>


    </div>

</div>


</body>

</html>

<?php

    $stmt->close();

    mysqli_close($conn);

    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Examination Slip -
        <?php
        echo htmlspecialchars(
            $registration['exam_code']
        );
        ?>
    </title>
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <link rel="stylesheet"
          href="../style.css">


    <style>

        /* =========================================
           PAGE
        ========================================= */

        .slip-page {

            width: 100%;

            padding: 35px 20px 50px;

        }


        /* =========================================
           SLIP
        ========================================= */

        .exam-slip {

            width: 100%;

            max-width: 850px;

            margin: 0 auto;

            background: #ffffff;

            border: 1px solid #d5dee9;

            border-radius: 12px;

            box-shadow:
                0 8px 30px rgba(
                    0,
                    0,
                    0,
                    0.08
                );

            overflow: hidden;

        }


        /* =========================================
           HEADER
        ========================================= */

        .slip-header {

            text-align: center;

            padding: 35px 30px 25px;

            background: #f7faff;

            border-bottom: 4px solid #0b3d91;

        }


        .institution-name {

            margin: 0;

            color: #123b70;

            font-size: 26px;

            font-weight: 800;

            letter-spacing: 0.5px;

        }


        .system-name {

            margin: 8px 0 0;

            color: #65788e;

            font-size: 13px;

            text-transform: uppercase;

            letter-spacing: 1px;

        }


        .slip-title {

            margin: 22px 0 0;

            color: #0b3d91;

            font-size: 22px;

            font-weight: 800;

            letter-spacing: 0.5px;

        }


        .slip-subtitle {

            margin: 6px 0 0;

            color: #65788e;

            font-size: 13px;

        }


        /* =========================================
           APPROVED BADGE
        ========================================= */

        .approval-badge {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            margin-top: 18px;

            padding: 8px 15px;

            border-radius: 20px;

            background: #e8f8f4;

            color: #13795b;

            border: 1px solid #b8e7d8;

            font-size: 13px;

            font-weight: bold;

        }


        .approval-check {

            width: 20px;

            height: 20px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #198754;

            color: white;

            font-size: 12px;

        }


        /* =========================================
           CONTENT
        ========================================= */

        .slip-content {

            padding: 30px;

        }


        /* =========================================
           SECTION TITLES
        ========================================= */

        .section-title {

            display: flex;

            align-items: center;

            gap: 10px;

            margin: 0 0 15px;

            padding-bottom: 10px;

            border-bottom: 1px solid #e2e8f0;

            color: #123b70;

            font-size: 16px;

            font-weight: bold;

        }


        .section-title::before {

            content: "";

            width: 4px;

            height: 20px;

            border-radius: 2px;

            background: #0b3d91;

        }


        /* =========================================
           DETAILS TABLE
        ========================================= */

        .slip-table {

            width: 100%;

            border-collapse: collapse;

            margin-bottom: 30px;

        }


        .slip-table tr {

            border-bottom: 1px solid #e7edf4;

        }


        .slip-table tr:last-child {

            border-bottom: none;

        }


        .slip-table th {

            width: 35%;

            padding: 15px;

            text-align: left;

            color: #53677d;

            background: #f8fafc;

            font-size: 14px;

            font-weight: 600;

            border-right: 1px solid #e2e8f0;

        }


        .slip-table td {

            padding: 15px;

            color: #17365d;

            font-size: 14px;

            font-weight: 500;

        }


        /* =========================================
           EXAM CODE
        ========================================= */

        .exam-code {

            display: inline-block;

            padding: 6px 11px;

            background: #e8f1ff;

            color: #0b3d91;

            border-radius: 5px;

            font-weight: bold;

            letter-spacing: 0.5px;

        }


        /* =========================================
           STATUS
        ========================================= */

        .status-approved {

            display: inline-block;

            padding: 6px 12px;

            background: #e8f8f4;

            color: #13795b;

            border: 1px solid #b8e7d8;

            border-radius: 5px;

            font-size: 13px;

            font-weight: bold;

        }


        /* =========================================
           IMPORTANT NOTICE
        ========================================= */

        .notice {

            margin-top: 10px;

            padding: 18px 20px;

            background: #f7faff;

            border: 1px solid #dbe6f2;

            border-left: 4px solid #0b3d91;

            border-radius: 6px;

        }


        .notice-title {

            margin: 0 0 6px;

            color: #123b70;

            font-size: 14px;

            font-weight: bold;

        }


        .notice p {

            margin: 0;

            color: #65788e;

            font-size: 13px;

            line-height: 1.6;

        }


        /* =========================================
           SIGNATURE AREA
        ========================================= */

        .signature-section {

            display: flex;

            justify-content: space-between;

            gap: 40px;

            margin-top: 45px;

            padding-top: 25px;

            border-top: 1px solid #e2e8f0;

        }


        .signature-box {

            width: 45%;

            color: #53677d;

            font-size: 13px;

        }


        .signature-line {

            height: 35px;

            border-bottom: 1px solid #65788e;

            margin-bottom: 8px;

        }


        .signature-label {

            font-weight: bold;

            color: #17365d;

        }


        /* =========================================
           ACTION AREA
        ========================================= */

        .slip-actions {

            max-width: 850px;

            margin: 25px auto 0;

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 12px;

            flex-wrap: wrap;

        }


        .action-button {

            display: inline-block;

            padding: 12px 22px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition:
                background 0.2s ease,
                transform 0.2s ease,
                box-shadow 0.2s ease;

        }


        /* =========================================
           PRINT BUTTON
        ========================================= */

        .print-button {

            border: none;

            background: #0b3d91;

            color: #ffffff;

        }


        .print-button:hover {

            background: #082b66;

            transform: translateY(-1px);

            box-shadow:
                0 5px 12px rgba(
                    11,
                    61,
                    145,
                    0.2
                );

        }


        /* =========================================
           BACK BUTTON
        ========================================= */

        .back-button {

            background: #ffffff;

            color: #17365d;

            border: 1px solid #cbd5e1;

        }


        .back-button:hover {

            background: #f4f8fc;

            border-color: #0b3d91;

            color: #0b3d91;

            transform: translateY(-1px);

        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 700px) {

            .slip-page {

                padding: 20px 12px 35px;

            }


            .slip-header {

                padding: 25px 20px 20px;

            }


            .institution-name {

                font-size: 21px;

            }


            .slip-title {

                font-size: 19px;

            }


            .slip-content {

                padding: 20px;

            }


            .slip-table th {

                width: 40%;

            }


            .slip-table th,
            .slip-table td {

                padding: 12px 10px;

                font-size: 13px;

            }


            .signature-section {

                flex-direction: column;

                gap: 25px;

            }


            .signature-box {

                width: 100%;

            }


            .slip-actions {

                flex-direction: column;

                padding: 0 12px;

            }


            .action-button {

                width: 100%;

                text-align: center;

            }

        }


        /* =========================================
           PRINT STYLING
        ========================================= */

        @media print {

            @page {

                size: A4;

                margin: 15mm;

            }


            html,
            body {

                background: #ffffff !important;

                margin: 0;

                padding: 0;

            }


            body {

                font-family: Arial, Helvetica, sans-serif;

            }


            .slip-page {

                padding: 0;

            }


            .exam-slip {

                width: 100%;

                max-width: none;

                margin: 0;

                border: 1px solid #000;

                border-radius: 0;

                box-shadow: none;

            }


            .slip-header {

                background: #ffffff !important;

                border-bottom: 2px solid #000;

            }


            .slip-content {

                padding: 20px;

            }


            .slip-table th {

                background: #f2f2f2 !important;

                color: #000;

            }


            .slip-table td {

                color: #000;

            }


            .institution-name,
            .slip-title,
            .section-title,
            .section-title::before {

                color: #000;

            }


            .system-name,
            .slip-subtitle,
            .slip-table th {

                color: #333;

            }


            .approval-badge {

                background: #ffffff !important;

                color: #000;

                border: 1px solid #000;

            }


            .approval-check {

                background: #000;

                color: #fff;

            }


            .exam-code {

                background: #ffffff !important;

                color: #000;

                border: 1px solid #000;

            }


            .status-approved {

                background: #ffffff !important;

                color: #000;

                border: 1px solid #000;

            }


            .notice {

                background: #ffffff !important;

                border: 1px solid #000;

                border-left: 3px solid #000;

            }


            .slip-actions,
            nav,
            .menu {

                display: none !important;

            }

        }

    </style>

</head>


<body>


<?php include("../menu.php"); ?>


<!-- ==================================================
     EXAMINATION SLIP
================================================== -->

<div class="slip-page">


    <div class="exam-slip">


        <!-- =========================================
             HEADER
        ========================================== -->

        <div class="slip-header">


            <h1 class="institution-name">

                ONLINE EXAM REGISTRATION SYSTEM

            </h1>


            <p class="system-name">

                Examination Management Portal

            </p>


            <h2 class="slip-title">

                EXAMINATION SLIP

            </h2>


            <p class="slip-subtitle">

                Official examination registration document

            </p>


            <div class="approval-badge">

                <span class="approval-check">
                    ✓
                </span>

                Registration Approved

            </div>


        </div>


        <!-- =========================================
             CONTENT
        ========================================== -->

        <div class="slip-content">


            <!-- =====================================
                 STUDENT INFORMATION
            ====================================== -->

            <h3 class="section-title">

                Student Information

            </h3>


            <table class="slip-table">


                <tr>

                    <th>
                        Student Name
                    </th>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $registration['full_name']
                        );
                        ?>
                    </td>

                </tr>


                <tr>

                    <th>
                        Registration Number
                    </th>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $registration['reg_no']
                        );
                        ?>
                    </td>

                </tr>


                <tr>

                    <th>
                        Student Email
                    </th>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $registration['email']
                        );
                        ?>
                    </td>

                </tr>


                <tr>

                    <th>
                        Course
                    </th>

                    <td>

                        <?php

                        if (!empty(
                            $registration['course_code']
                        )) {

                            echo htmlspecialchars(
                                $registration['course_code']
                            );

                            echo " - ";

                            echo htmlspecialchars(
                                $registration['course_name']
                            );

                        } else {

                            echo "N/A";

                        }

                        ?>

                    </td>

                </tr>


            </table>


            <!-- =====================================
                 EXAMINATION INFORMATION
            ====================================== -->

            <h3 class="section-title">

                Examination Information

            </h3>


            <table class="slip-table">


                <tr>

                    <th>
                        Examination Code
                    </th>

                    <td>

                        <span class="exam-code">

                            <?php
                            echo htmlspecialchars(
                                $registration['exam_code']
                            );
                            ?>

                        </span>

                    </td>

                </tr>


                <tr>

                    <th>
                        Examination Name
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $registration['exam_name']
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Examination Date
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $registration['exam_date']
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Examination Venue
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $registration['venue']
                        );
                        ?>

                    </td>

                </tr>


            </table>


            <!-- =====================================
                 REGISTRATION INFORMATION
            ====================================== -->

            <h3 class="section-title">

                Registration Information

            </h3>


            <table class="slip-table">


                <tr>

                    <th>
                        Registration Date
                    </th>

                    <td>

                        <?php
                        echo htmlspecialchars(
                            $registration['registration_date']
                        );
                        ?>

                    </td>

                </tr>


                <tr>

                    <th>
                        Registration Status
                    </th>

                    <td>

                        <span class="status-approved">

                            <?php
                            echo htmlspecialchars(
                                $registration['status']
                            );
                            ?>

                        </span>

                    </td>

                </tr>


            </table>


            <!-- =====================================
                 NOTICE
            ====================================== -->

            <div class="notice">


                <p class="notice-title">

                    Important Notice

                </p>


                <p>

                    Please carry this examination slip
                    and a valid student identification
                    document when reporting for the
                    examination. You may be required to
                    present this slip before being allowed
                    into the examination venue.

                </p>


            </div>


            <!-- =====================================
                 SIGNATURES
            ====================================== -->

            <div class="signature-section">


                <div class="signature-box">

                    <div class="signature-line"></div>

                    <span class="signature-label">

                        Student Signature

                    </span>

                </div>


                <div class="signature-box">

                    <div class="signature-line"></div>

                    <span class="signature-label">

                        Examination Officer

                    </span>

                </div>


            </div>


        </div>


    </div>


    <!-- =============================================
         ACTION BUTTONS
    ============================================== -->

    <div class="slip-actions">


        <button
            type="button"
            class="action-button print-button"
            onclick="window.print()"
        >

            🖨 Print Examination Slip

        </button>


        <a
            href="../registrations/my_registrations.php"
            class="action-button back-button"
        >

            ← Back to My Registrations

        </a>


    </div>


</div>


</body>

</html>


<?php

$stmt->close();

mysqli_close($conn);

?>