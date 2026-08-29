<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

// Only students can view their registrations
if ($_SESSION['role'] != "student") {
    die("Access Denied");
}

include("../db.php");

// Get the logged-in student's email
$email = $_SESSION['email'];

// Find the student ID
$stmt = $conn->prepare(
    "SELECT id, reg_no, full_name
     FROM students
     WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$student_result = $stmt->get_result();

if (mysqli_num_rows($student_result) == 0) {
    die("Student record not found.");
}

$student = mysqli_fetch_assoc($student_result);

$student_id = $student['id'];

$stmt->close();


// Get the student's examination registrations
$sql = "SELECT
            r.id AS registration_id,
            r.status,
            r.registration_date,
            e.exam_code,
            e.exam_name,
            e.exam_date,
            e.venue,
            e.registration_deadline,
            c.course_code,
            c.course_name
        FROM registrations r
        INNER JOIN exams e
            ON r.exam_id = e.id
        LEFT JOIN courses c
            ON e.course_id = c.id
        WHERE r.student_id = ?
        ORDER BY r.registration_date DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $student_id);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Registrations - Online Exam Registration System</title>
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

            padding: 40px 20px;

            width: 100%;

        }


        /* =========================================
           PAGE CARD
        ========================================= */

        .page-card {

            width: 100%;

            max-width: 1200px;

            margin: 0 auto;

            background: white;

            border-radius: 12px;

            padding: 35px;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);

        }


        /* =========================================
           PAGE HEADING
        ========================================= */

        .page-heading {

            text-align: center;

            margin-bottom: 30px;

        }


        .page-icon {

            width: 60px;

            height: 60px;

            border-radius: 50%;

            background: #e8f1ff;

            display: flex;

            align-items: center;

            justify-content: center;

            margin: 0 auto 15px;

            font-size: 28px;

        }


        .page-heading h1 {

            color: #123b70;

            font-size: 28px;

            margin-bottom: 8px;

        }


        .page-heading p {

            color: #718096;

            font-size: 14px;

        }


        /* =========================================
           STUDENT INFORMATION
        ========================================= */

        .student-info {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 15px;

            margin-bottom: 30px;

        }


        .info-item {

            background: #f4f8ff;

            border: 1px solid #dce8f7;

            border-radius: 8px;

            padding: 17px 20px;

        }


        .info-label {

            display: block;

            color: #718096;

            font-size: 12px;

            text-transform: uppercase;

            font-weight: bold;

            margin-bottom: 6px;

            letter-spacing: 0.4px;

        }


        .info-value {

            color: #123b70;

            font-size: 15px;

            font-weight: 600;

        }


        /* =========================================
           SECTION HEADER
        ========================================= */

        .section-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .section-header h2 {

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

        }


        /* =========================================
           TABLE CONTAINER
        ========================================= */

        .table-container {

            width: 100%;

            overflow-x: auto;

            border: 1px solid #dce5ef;

            border-radius: 9px;

        }


        /* =========================================
           TABLE
        ========================================= */

        .registration-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1000px;

        }


        .registration-table th {

            background: #0b3d91;

            color: white;

            padding: 15px 13px;

            text-align: left;

            font-size: 13px;

            white-space: nowrap;

        }


        .registration-table td {

            padding: 15px 13px;

            border-bottom: 1px solid #e5eaf0;

            color: #52677e;

            font-size: 13px;

            vertical-align: middle;

        }


        .registration-table tbody tr {

            background: white;

            transition: background 0.2s ease;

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

            font-weight: bold;

            color: #0b3d91;

        }


        /* =========================================
           STATUS
        ========================================= */

        .status {

            display: inline-block;

            padding: 6px 11px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: bold;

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
           SLIP BUTTON
        ========================================= */

        .slip-button {

            display: inline-block;

            margin-top: 9px;

            padding: 8px 11px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 5px;

            font-size: 11px;

            font-weight: bold;

            white-space: nowrap;

            transition: 0.2s;

        }


        .slip-button:hover {

            background: #082f72;

            transform: translateY(-1px);

        }


        /* =========================================
           NO REGISTRATIONS
        ========================================= */

        .empty-state {

            text-align: center;

            padding: 50px 20px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 9px;

        }


        .empty-icon {

            font-size: 40px;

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

            margin-bottom: 20px;

        }


        /* =========================================
           BUTTONS
        ========================================= */

        .action-buttons {

            display: flex;

            justify-content: center;

            gap: 15px;

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #e2e8f0;

        }


        .button {

            display: inline-block;

            padding: 12px 20px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 13px;

            font-weight: bold;

            transition: 0.2s;

        }


        .primary-button {

            background: #0b3d91;

            color: white;

        }


        .primary-button:hover {

            background: #082f72;

            transform: translateY(-2px);

        }


        .secondary-button {

            background: white;

            color: #0b3d91;

            border: 1px solid #0b3d91;

        }


        .secondary-button:hover {

            background: #edf4ff;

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


            .page-card {

                padding: 25px 15px;

            }


            .page-heading h1 {

                font-size: 24px;

            }


            .student-info {

                grid-template-columns: 1fr;

            }


            .section-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 10px;

            }


            .action-buttons {

                flex-direction: column;

            }


            .button {

                text-align: center;

                width: 100%;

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

        <div class="page-card">


            <!-- PAGE HEADING -->

            <div class="page-heading">

                <div class="page-icon">
                    📋
                </div>

                <h1>
                    My Examination Registrations
                </h1>

                <p>
                    View and track your examination registrations.
                </p>

            </div>



            <!-- STUDENT INFORMATION -->

            <div class="student-info">

                <div class="info-item">

                    <span class="info-label">
                        Student Name
                    </span>

                    <span class="info-value">

                        <?php
                        echo htmlspecialchars(
                            $student['full_name']
                        );
                        ?>

                    </span>

                </div>


                <div class="info-item">

                    <span class="info-label">
                        Registration Number
                    </span>

                    <span class="info-value">

                        <?php
                        echo htmlspecialchars(
                            $student['reg_no']
                        );
                        ?>

                    </span>

                </div>

            </div>



            <?php

            if (mysqli_num_rows($result) > 0) {

            ?>


                <!-- REGISTRATIONS -->

                <div class="section-header">

                    <h2>
                        Examination Registrations
                    </h2>

                    <span class="registration-count">

                        <?php
                        echo mysqli_num_rows($result);
                        ?>

                        Registration(s)

                    </span>

                </div>



                <!-- TABLE -->

                <div class="table-container">

                    <table class="registration-table">

                        <thead>

                            <tr>

                                <th>
                                    ID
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

                            </tr>

                        </thead>


                        <tbody>

                        <?php

                        while (
                            $row = mysqli_fetch_assoc($result)
                        ) {

                        ?>

                            <tr>

                                <td>

                                    <span class="registration-id">

                                        <?php
                                        echo $row['registration_id'];
                                        ?>

                                    </span>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['exam_code']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $row['exam_name']
                                        );
                                        ?>

                                    </strong>

                                </td>


                                <td>

                                    <?php

                                    if (
                                        !empty($row['course_code'])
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


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['exam_date']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['venue']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $row['registration_date']
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php

                                    $status_class = "status-pending";

                                    if (
                                        $row['status'] == "Approved"
                                    ) {

                                        $status_class =
                                            "status-approved";

                                    } elseif (
                                        $row['status'] == "Rejected"
                                    ) {

                                        $status_class =
                                            "status-rejected";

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


                                    <?php

                                    if (
                                        $row['status'] == "Approved"
                                    ) {

                                    ?>

                                        <br>

                                        <a
                                            href="../students/generate_slip.php?id=<?php echo $row['registration_id']; ?>"
                                            class="slip-button"
                                        >
                                            📄 Generate Examination Slip
                                        </a>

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
                        You have not registered for any
                        examinations yet.
                    </p>

                    <a
                        href="add_registration.php"
                        class="button primary-button"
                    >
                        📝 Register for an Examination
                    </a>

                </div>


            <?php

            }

            ?>



            <!-- BOTTOM ACTIONS -->

            <div class="action-buttons">

                <a
                    href="add_registration.php"
                    class="button primary-button"
                >
                    📝 Register for an Examination
                </a>


                <a
                    href="../dashboard.php"
                    class="button secondary-button"
                >
                    ← Back to Dashboard
                </a>

            </div>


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

$stmt->close();

mysqli_close($conn);

?>