<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../../login.php");
    exit();
}

// Only admin can access this page
if ($_SESSION['role'] != "admin") {
    die("Access Denied");
}

include("../../db.php");


// Get all examination registrations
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
        ORDER BY r.registration_date DESC";


$result = mysqli_query($conn, $sql);


// Check if query worked
if (!$result) {
    die(
        "Error retrieving registrations: "
        . mysqli_error($conn)
    );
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
        Manage Registrations - Online Exam Registration System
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


        /* =========================================
           PAGE CONTAINER
        ========================================= */

        .page-container {

            width: 100%;

            max-width: 1400px;

            margin: auto;

        }


        /* =========================================
           PAGE HEADING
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


        .page-heading-top {

            display: flex;

            align-items: center;

            gap: 15px;

        }


        .page-icon {

            width: 60px;

            height: 60px;

            border-radius: 50%;

            background: #e8f1ff;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 28px;

            flex-shrink: 0;

        }


        .page-heading h1 {

            color: #123b70;

            font-size: 27px;

            margin-bottom: 7px;

        }


        .page-heading p {

            color: #718096;

            font-size: 14px;

            line-height: 1.5;

        }


        /* =========================================
           ADMIN INFO
        ========================================= */

        .admin-info {

            margin-top: 22px;

            padding-top: 18px;

            border-top: 1px solid #e2e8f0;

            display: flex;

            gap: 30px;

            flex-wrap: wrap;

        }


        .admin-info-item {

            font-size: 13px;

            color: #718096;

        }


        .admin-info-item strong {

            color: #40566f;

        }


        /* =========================================
           TABLE CARD
        ========================================= */

        .table-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 25px;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.07);

        }


        /* =========================================
           TABLE HEADER
        ========================================= */

        .table-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

            gap: 15px;

        }


        .table-header h2 {

            color: #123b70;

            font-size: 20px;

        }


        .registration-count {

            background: #e8f1ff;

            color: #0b3d91;

            padding: 7px 13px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

            white-space: nowrap;

        }


        /* =========================================
           TABLE WRAPPER
        ========================================= */

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

            border: 1px solid #dce5ef;

            border-radius: 8px;

        }


        /* =========================================
           TABLE
        ========================================= */

        .registration-table {

            width: 100%;

            min-width: 1250px;

            border-collapse: collapse;

        }


        .registration-table th {

            background: #0b3d91;

            color: white;

            padding: 14px 12px;

            text-align: left;

            font-size: 12px;

            white-space: nowrap;

        }


        .registration-table td {

            padding: 14px 12px;

            border-bottom: 1px solid #e5eaf0;

            font-size: 12px;

            color: #52677e;

            vertical-align: middle;

        }


        .registration-table tbody tr {

            background: white;

            transition: 0.2s;

        }


        .registration-table tbody tr:hover {

            background: #f7faff;

        }


        .registration-table tbody tr:last-child td {

            border-bottom: none;

        }


        /* =========================================
           REGISTRATION ID
        ========================================= */

        .registration-id {

            color: #0b3d91;

            font-weight: bold;

        }


        /* =========================================
           STUDENT NAME
        ========================================= */

        .student-name {

            color: #17365d;

            font-weight: bold;

        }


        /* =========================================
           EXAM NAME
        ========================================= */

        .exam-name {

            color: #17365d;

            font-weight: 600;

        }


        /* =========================================
           STATUS
        ========================================= */

        .status {

            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;

            white-space: nowrap;

        }


        .status-pending {

            background: #fff4d6;

            color: #806400;

        }


        .status-approved {

            background: #e5f7ef;

            color: #21704f;

        }


        .status-rejected {

            background: #fdeaea;

            color: #a33a3a;

        }


        /* =========================================
           ACTION BUTTONS
        ========================================= */

        .action-button {

            display: inline-block;

            padding: 8px 12px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 11px;

            font-weight: bold;

            margin: 2px;

            transition: 0.2s;

            white-space: nowrap;

        }


        .approve-button {

            background: #e5f7ef;

            color: #21704f;

            border: 1px solid #c6e8d8;

        }


        .approve-button:hover {

            background: #21704f;

            color: white;

        }


        .reject-button {

            background: #fdeaea;

            color: #a33a3a;

            border: 1px solid #f1cccc;

        }


        .reject-button:hover {

            background: #a33a3a;

            color: white;

        }


        .no-action {

            color: #9aa7b5;

            font-size: 11px;

            font-style: italic;

        }


        /* =========================================
           EMPTY STATE
        ========================================= */

        .empty-state {

            text-align: center;

            padding: 60px 20px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 8px;

        }


        .empty-icon {

            font-size: 42px;

            margin-bottom: 15px;

        }


        .empty-state h3 {

            color: #40566f;

            font-size: 19px;

            margin-bottom: 8px;

        }


        .empty-state p {

            color: #718096;

            font-size: 14px;

        }


        /* =========================================
           BACK BUTTON
        ========================================= */

        .bottom-actions {

            margin-top: 25px;

            display: flex;

            justify-content: center;

        }


        .back-button {

            display: inline-block;

            padding: 12px 22px;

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
           MOBILE
        ========================================= */

        @media (max-width: 700px) {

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


            .table-card {

                padding: 18px;

            }


            .table-header {

                flex-direction: column;

                align-items: flex-start;

            }


            .admin-info {

                flex-direction: column;

                gap: 10px;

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

                <div class="page-heading-top">

                    <div class="page-icon">
                        📋
                    </div>

                    <div>

                        <h1>
                            Examination Registrations
                        </h1>

                        <p>
                            Review and manage student examination
                            registration requests.
                        </p>

                    </div>

                </div>


                <div class="admin-info">

                    <div class="admin-info-item">

                        <strong>
                            Administrator:
                        </strong>

                        <?php
                        echo htmlspecialchars(
                            $_SESSION['user']
                        );
                        ?>

                    </div>


                    <div class="admin-info-item">

                        <strong>
                            Role:
                        </strong>

                        <?php
                        echo htmlspecialchars(
                            ucfirst($_SESSION['role'])
                        );
                        ?>

                    </div>

                </div>

            </section>



            <!-- REGISTRATIONS -->

            <section class="table-card">


                <div class="table-header">

                    <h2>
                        Student Registration Requests
                    </h2>


                    <span class="registration-count">

                        <?php
                        echo mysqli_num_rows($result);
                        ?>

                        Registration(s)

                    </span>

                </div>



                <?php

                if (mysqli_num_rows($result) > 0) {

                ?>


                    <div class="table-wrapper">

                        <table class="registration-table">

                            <thead>

                                <tr>

                                    <th>
                                        ID
                                    </th>

                                    <th>
                                        Registration Number
                                    </th>

                                    <th>
                                        Student Name
                                    </th>

                                    <th>
                                        Email
                                    </th>

                                    <th>
                                        Exam Code
                                    </th>

                                    <th>
                                        Exam Name
                                    </th>

                                    <th>
                                        Course
                                    </th>

                                    <th>
                                        Exam Date
                                    </th>

                                    <th>
                                        Venue
                                    </th>

                                    <th>
                                        Registration Date
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th>
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                            <?php

                            while (
                                $row =
                                mysqli_fetch_assoc($result)
                            ) {

                            ?>

                                <tr>


                                    <!-- ID -->

                                    <td>

                                        <span
                                            class="registration-id"
                                        >

                                            <?php
                                            echo $row[
                                                'registration_id'
                                            ];
                                            ?>

                                        </span>

                                    </td>



                                    <!-- REGISTRATION NUMBER -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['reg_no']
                                        );
                                        ?>

                                    </td>



                                    <!-- STUDENT NAME -->

                                    <td>

                                        <span
                                            class="student-name"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $row['full_name']
                                            );
                                            ?>

                                        </span>

                                    </td>



                                    <!-- EMAIL -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['email']
                                        );
                                        ?>

                                    </td>



                                    <!-- EXAM CODE -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['exam_code']
                                        );
                                        ?>

                                    </td>



                                    <!-- EXAM NAME -->

                                    <td>

                                        <span
                                            class="exam-name"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $row['exam_name']
                                            );
                                            ?>

                                        </span>

                                    </td>



                                    <!-- COURSE -->

                                    <td>

                                        <?php

                                        if (
                                            !empty(
                                                $row['course_code']
                                            )
                                        ) {

                                            echo htmlspecialchars(
                                                $row['course_code']
                                            )
                                            . " - "
                                            . htmlspecialchars(
                                                $row['course_name']
                                            );

                                        } else {

                                            echo "N/A";

                                        }

                                        ?>

                                    </td>



                                    <!-- EXAM DATE -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['exam_date']
                                        );
                                        ?>

                                    </td>



                                    <!-- VENUE -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['venue']
                                        );
                                        ?>

                                    </td>



                                    <!-- REGISTRATION DATE -->

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $row[
                                                'registration_date'
                                            ]
                                        );
                                        ?>

                                    </td>



                                    <!-- STATUS -->

                                    <td>

                                        <?php

                                        if (
                                            $row['status']
                                            == "Pending"
                                        ) {

                                            $status_class =
                                                "status-pending";

                                        } elseif (
                                            $row['status']
                                            == "Approved"
                                        ) {

                                            $status_class =
                                                "status-approved";

                                        } elseif (
                                            $row['status']
                                            == "Rejected"
                                        ) {

                                            $status_class =
                                                "status-rejected";

                                        } else {

                                            $status_class =
                                                "status-pending";

                                        }

                                        ?>


                                        <span
                                            class="status
                                            <?php
                                            echo $status_class;
                                            ?>"
                                        >

                                            <?php
                                            echo htmlspecialchars(
                                                $row['status']
                                            );
                                            ?>

                                        </span>

                                    </td>



                                    <!-- ACTION -->

                                    <td>

                                        <?php

                                        if (
                                            $row['status']
                                            == "Pending"
                                        ) {

                                        ?>


                                            <a
                                                href="approve_registration.php?id=<?php echo $row['registration_id']; ?>"
                                                class="action-button approve-button"
                                                onclick="return confirm('Approve this registration?')"
                                            >
                                                ✓ Approve
                                            </a>


                                            <a
                                                href="reject_registration.php?id=<?php echo $row['registration_id']; ?>"
                                                class="action-button reject-button"
                                                onclick="return confirm('Reject this registration?')"
                                            >
                                                ✕ Reject
                                            </a>


                                        <?php

                                        } else {

                                        ?>

                                            <span
                                                class="no-action"
                                            >
                                                No Action
                                            </span>

                                        <?php

                                        }

                                        ?>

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


                    <!-- EMPTY STATE -->

                    <div class="empty-state">

                        <div class="empty-icon">
                            📭
                        </div>

                        <h3>
                            No Examination Registrations
                        </h3>

                        <p>
                            There are currently no student
                            examination registration requests.
                        </p>

                    </div>


                <?php

                }

                ?>


                <!-- BACK BUTTON -->

                <div class="bottom-actions">

                    <a
                        href="../../dashboard.php"
                        class="back-button"
                    >
                        ← Back to Admin Dashboard
                    </a>

                </div>


            </section>

        </div>

    </main>



    <!-- FOOTER -->

    <footer class="footer">

        © 2026 Online Exam Registration System.
        All Rights Reserved.

    </footer>


</body>

</html>


<?php

mysqli_close($conn);

?>