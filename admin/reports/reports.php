<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../../login.php");
    exit();
}

// Only administrators can access reports
if ($_SESSION['role'] !== 'admin') {
    die("Access Denied. Only administrators can view reports.");
}

include("../../db.php");


// ================================
// TOTAL STUDENTS
// ================================

$student_query = "SELECT COUNT(*) AS total FROM students";

$student_result = mysqli_query($conn, $student_query);

$student_data = mysqli_fetch_assoc($student_result);

$total_students = $student_data['total'];


// ================================
// TOTAL COURSES
// ================================

$course_query = "SELECT COUNT(*) AS total FROM courses";

$course_result = mysqli_query($conn, $course_query);

$course_data = mysqli_fetch_assoc($course_result);

$total_courses = $course_data['total'];


// ================================
// TOTAL EXAMS
// ================================

$exam_query = "SELECT COUNT(*) AS total FROM exams";

$exam_result = mysqli_query($conn, $exam_query);

$exam_data = mysqli_fetch_assoc($exam_result);

$total_exams = $exam_data['total'];


// ================================
// TOTAL REGISTRATIONS
// ================================

$registration_query =
    "SELECT COUNT(*) AS total FROM registrations";

$registration_result =
    mysqli_query($conn, $registration_query);

$registration_data =
    mysqli_fetch_assoc($registration_result);

$total_registrations =
    $registration_data['total'];


// ================================
// PENDING REGISTRATIONS
// ================================

$pending_query =
    "SELECT COUNT(*) AS total
     FROM registrations
     WHERE status = 'Pending'";

$pending_result =
    mysqli_query($conn, $pending_query);

$pending_data =
    mysqli_fetch_assoc($pending_result);

$pending_registrations =
    $pending_data['total'];


// ================================
// APPROVED REGISTRATIONS
// ================================

$approved_query =
    "SELECT COUNT(*) AS total
     FROM registrations
     WHERE status = 'Approved'";

$approved_result =
    mysqli_query($conn, $approved_query);

$approved_data =
    mysqli_fetch_assoc($approved_result);

$approved_registrations =
    $approved_data['total'];


// ================================
// REJECTED REGISTRATIONS
// ================================

$rejected_query =
    "SELECT COUNT(*) AS total
     FROM registrations
     WHERE status = 'Rejected'";

$rejected_result =
    mysqli_query($conn, $rejected_query);

$rejected_data =
    mysqli_fetch_assoc($rejected_result);

$rejected_registrations =
    $rejected_data['total'];


// ================================
// REGISTRATIONS BY EXAM
// ================================

$exam_registration_query =
    "SELECT
        e.exam_code,
        e.exam_name,
        COUNT(r.id) AS registration_count
     FROM exams e
     LEFT JOIN registrations r
        ON e.id = r.exam_id
     GROUP BY e.id
     ORDER BY registration_count DESC";

$exam_registration_result =
    mysqli_query($conn, $exam_registration_query);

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
        Admin Reports - Online Exam Registration System
    </title>
    <link rel="icon"
          type="image/jpg"
          href="../../favicon.jpg">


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

            width: 100%;

            padding: 40px 20px;

        }


        .page-container {

            width: 100%;

            max-width: 1250px;

            margin: auto;

        }


        /* =========================================
           PAGE TITLE
        ========================================= */

        .page-heading {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 30px;

            margin-bottom: 25px;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.07);

        }


        .heading-content {

            display: flex;

            align-items: center;

            gap: 15px;

        }


        .heading-icon {

            width: 60px;

            height: 60px;

            background: #e8f1ff;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 28px;

            flex-shrink: 0;

        }


        .page-heading h1 {

            font-size: 27px;

            color: #123b70;

            margin-bottom: 7px;

        }


        .page-heading p {

            color: #718096;

            font-size: 14px;

        }


        /* =========================================
           SECTION TITLE
        ========================================= */

        .section-title {

            color: #123b70;

            font-size: 20px;

            margin-bottom: 18px;

        }


        /* =========================================
           SUMMARY CARDS
        ========================================= */

        .summary-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 30px;

        }


        .summary-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 10px;

            padding: 24px;

            box-shadow:
                0 5px 18px rgba(0, 0, 0, 0.06);

            transition: 0.2s;

        }


        .summary-card:hover {

            transform: translateY(-3px);

            box-shadow:
                0 8px 22px rgba(0, 0, 0, 0.09);

        }


        .card-icon {

            width: 45px;

            height: 45px;

            background: #e8f1ff;

            border-radius: 8px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 22px;

            margin-bottom: 15px;

        }


        .card-label {

            color: #718096;

            font-size: 13px;

            margin-bottom: 7px;

        }


        .card-number {

            font-size: 30px;

            font-weight: bold;

            color: #123b70;

        }


        /* =========================================
           STATUS SECTION
        ========================================= */

        .status-section {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 25px;

            margin-bottom: 30px;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.06);

        }


        .status-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 18px;

        }


        .status-card {

            padding: 22px;

            border-radius: 9px;

            border: 1px solid;

        }


        .status-card h3 {

            font-size: 14px;

            margin-bottom: 10px;

        }


        .status-number {

            font-size: 28px;

            font-weight: bold;

        }


        /* Pending */

        .pending {

            background: #fff8e8;

            border-color: #f0dfb8;

            color: #806400;

        }


        /* Approved */

        .approved {

            background: #e8f7ef;

            border-color: #c7e8d7;

            color: #21704f;

        }


        /* Rejected */

        .rejected {

            background: #fff0f0;

            border-color: #f0cccc;

            color: #a33a3a;

        }


        /* =========================================
           REPORT TABLE CARD
        ========================================= */

        .report-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 25px;

            margin-bottom: 30px;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.06);

        }


        .report-card h2 {

            color: #123b70;

            font-size: 20px;

            margin-bottom: 20px;

        }


        /* =========================================
           TABLE
        ========================================= */

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

            border: 1px solid #dce5ef;

            border-radius: 8px;

        }


        table {

            width: 100%;

            border-collapse: collapse;

        }


        th {

            background: #0b3d91;

            color: white;

            padding: 14px;

            text-align: left;

            font-size: 13px;

        }


        td {

            padding: 14px;

            border-bottom: 1px solid #e5eaf0;

            font-size: 13px;

            color: #52677e;

        }


        tr:last-child td {

            border-bottom: none;

        }


        tbody tr:hover {

            background: #f7faff;

        }


        .number-cell {

            font-weight: bold;

            color: #0b3d91;

        }


        /* =========================================
           EMPTY STATE
        ========================================= */

        .empty-state {

            text-align: center;

            padding: 45px 20px;

            background: #f8fafc;

            border-radius: 8px;

            border: 1px solid #e2e8f0;

        }


        .empty-icon {

            font-size: 38px;

            margin-bottom: 12px;

        }


        .empty-state h3 {

            color: #40566f;

            margin-bottom: 7px;

        }


        .empty-state p {

            color: #718096;

            font-size: 13px;

        }


        /* =========================================
           BACK BUTTON
        ========================================= */

        .bottom-actions {

            display: flex;

            justify-content: center;

            margin-top: 10px;

        }


        .back-button {

            display: inline-block;

            padding: 12px 23px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            transition: 0.2s;

        }


        .back-button:hover {

            background: #082f72;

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
           RESPONSIVE
        ========================================= */

        @media (max-width: 900px) {

            .summary-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 650px) {

            .header {

                padding: 16px 20px;

            }


            .header-title {

                font-size: 16px;

            }


            .main {

                padding: 25px 12px;

            }


            .page-heading {

                padding: 25px 20px;

            }


            .page-heading h1 {

                font-size: 23px;

            }


            .summary-grid {

                grid-template-columns: 1fr;

            }


            .status-grid {

                grid-template-columns: 1fr;

            }


            .report-card {

                padding: 18px;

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

<div class="page-container">


    <!-- PAGE HEADING -->

    <section class="page-heading">

        <div class="heading-content">

            <div class="heading-icon">
                📊
            </div>

            <div>

                <h1>
                    System Reports
                </h1>

                <p>
                    Examination system statistics and
                    registration reports.
                </p>

            </div>

        </div>

    </section>



    <!-- =====================================
         SYSTEM SUMMARY
    ====================================== -->

    <h2 class="section-title">
        System Summary
    </h2>


    <div class="summary-grid">


        <!-- STUDENTS -->

        <div class="summary-card">

            <div class="card-icon">
                👨‍🎓
            </div>

            <div class="card-label">
                Total Students
            </div>

            <div class="card-number">

                <?php
                echo $total_students;
                ?>

            </div>

        </div>


        <!-- COURSES -->

        <div class="summary-card">

            <div class="card-icon">
                📚
            </div>

            <div class="card-label">
                Total Courses
            </div>

            <div class="card-number">

                <?php
                echo $total_courses;
                ?>

            </div>

        </div>


        <!-- EXAMS -->

        <div class="summary-card">

            <div class="card-icon">
                📝
            </div>

            <div class="card-label">
                Total Examinations
            </div>

            <div class="card-number">

                <?php
                echo $total_exams;
                ?>

            </div>

        </div>


        <!-- REGISTRATIONS -->

        <div class="summary-card">

            <div class="card-icon">
                📋
            </div>

            <div class="card-label">
                Total Registrations
            </div>

            <div class="card-number">

                <?php
                echo $total_registrations;
                ?>

            </div>

        </div>


    </div>



    <!-- =====================================
         REGISTRATION STATUS
    ====================================== -->

    <section class="status-section">

        <h2 class="section-title">
            Registration Status
        </h2>


        <div class="status-grid">


            <!-- PENDING -->

            <div class="status-card pending">

                <h3>
                    ⏳ Pending
                </h3>

                <div class="status-number">

                    <?php
                    echo $pending_registrations;
                    ?>

                </div>

            </div>


            <!-- APPROVED -->

            <div class="status-card approved">

                <h3>
                    ✓ Approved
                </h3>

                <div class="status-number">

                    <?php
                    echo $approved_registrations;
                    ?>

                </div>

            </div>


            <!-- REJECTED -->

            <div class="status-card rejected">

                <h3>
                    ✕ Rejected
                </h3>

                <div class="status-number">

                    <?php
                    echo $rejected_registrations;
                    ?>

                </div>

            </div>


        </div>

    </section>



    <!-- =====================================
         REGISTRATIONS BY EXAM
    ====================================== -->

    <section class="report-card">

        <h2>
            Registrations by Examination
        </h2>


        <?php

        if (
            mysqli_num_rows(
                $exam_registration_result
            ) > 0
        ) {

        ?>


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Exam Code
                            </th>

                            <th>
                                Examination
                            </th>

                            <th>
                                Number of Registrations
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    while (
                        $row =
                        mysqli_fetch_assoc(
                            $exam_registration_result
                        )
                    ) {

                    ?>


                        <tr>

                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['exam_code']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['exam_name']
                                );

                                ?>

                            </td>


                            <td>

                                <span class="number-cell">

                                    <?php

                                    echo $row[
                                        'registration_count'
                                    ];

                                    ?>

                                </span>

                            </td>

                        </tr>


                    <?php

                    }

                    ?>


                    </tbody>

                </table>

            </div>


        <?php

        } else {

        ?>


            <div class="empty-state">

                <div class="empty-icon">
                    📊
                </div>

                <h3>
                    No Examination Data
                </h3>

                <p>
                    No examination registration data
                    is currently available.
                </p>

            </div>


        <?php

        }

        ?>


    </section>



    <!-- BACK -->

    <div class="bottom-actions">

        <a
            href="../../dashboard.php"
            class="back-button"
        >
            ← Back to Admin Dashboard
        </a>

    </div>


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


<?php

mysqli_close($conn);

?>