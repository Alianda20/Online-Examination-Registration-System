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
// 2. CONNECT TO DATABASE
// ======================================================

include("../db.php");


// ======================================================
// 3. GET EXAMS WITH COURSE INFORMATION
// ======================================================

$sql = "SELECT 
            exams.id,
            exams.exam_code,
            exams.exam_name,
            exams.exam_date,
            exams.venue,
            exams.registration_deadline,
            exams.created_at,
            courses.course_code,
            courses.course_name
        FROM exams
        INNER JOIN courses
            ON exams.course_id = courses.id
        ORDER BY exams.exam_date ASC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Examinations - Online Exam Registration System</title>
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">


    <style>

        /* =====================================================
           RESET
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =====================================================
           BODY
        ===================================================== */

        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            color: #17365d;

        }


        /* =====================================================
           MAIN CONTAINER
        ===================================================== */

        .page-container {

            width: 100%;

            max-width: 1250px;

            margin: 0 auto;

            padding: 35px 20px 50px;

        }


        /* =====================================================
           PAGE HEADER
        ===================================================== */

        .page-header {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 30px;

            margin-bottom: 25px;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.07);

        }


        .page-header h1 {

            color: #123b70;

            font-size: 28px;

            margin-bottom: 8px;

        }


        .page-header p {

            color: #65788e;

            font-size: 14px;

            line-height: 1.6;

        }


        /* =====================================================
           USER INFORMATION
        ===================================================== */

        .user-info {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-top: 20px;

            padding-top: 20px;

            border-top: 1px solid #e2e8f0;

        }


        .user-details {

            color: #65788e;

            font-size: 14px;

        }


        .user-details strong {

            color: #17365d;

        }


        /* =====================================================
           ROLE BADGE
        ===================================================== */

        .role-badge {

            display: inline-block;

            padding: 8px 15px;

            border-radius: 20px;

            background: #e8f1ff;

            color: #0b3d91;

            font-size: 12px;

            font-weight: bold;

            text-transform: uppercase;

        }


        /* =====================================================
           CONTENT CARD
        ===================================================== */

        .content-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 30px;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.07);

        }


        /* =====================================================
           SECTION HEADER
        ===================================================== */

        .section-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 25px;

        }


        .section-header h2 {

            color: #123b70;

            font-size: 21px;

        }


        .section-header p {

            color: #718096;

            font-size: 13px;

            margin-top: 5px;

        }


        /* =====================================================
           CREATE EXAM BUTTON
        ===================================================== */

        .add-button {

            display: inline-block;

            padding: 11px 18px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

            white-space: nowrap;

        }


        .add-button:hover {

            background: #082b66;

            transform: translateY(-2px);

        }


        /* =====================================================
           TABLE WRAPPER
        ===================================================== */

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

            border: 1px solid #dce5ef;

            border-radius: 8px;

        }


        /* =====================================================
           TABLE
        ===================================================== */

        .exam-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 950px;

        }


        .exam-table th {

            background: #0b3d91;

            color: white;

            padding: 14px 12px;

            text-align: left;

            font-size: 13px;

            font-weight: bold;

            white-space: nowrap;

        }


        .exam-table td {

            padding: 14px 12px;

            border-bottom: 1px solid #e2e8f0;

            color: #4a6078;

            font-size: 13px;

            vertical-align: middle;

        }


        .exam-table tr:last-child td {

            border-bottom: none;

        }


        .exam-table tbody tr:hover {

            background: #f7faff;

        }


        /* =====================================================
           EXAM CODE
        ===================================================== */

        .exam-code {

            font-weight: bold;

            color: #0b3d91;

        }


        /* =====================================================
           COURSE
        ===================================================== */

        .course-code {

            font-weight: bold;

            color: #17365d;

        }


        .course-name {

            display: block;

            color: #718096;

            margin-top: 3px;

            font-size: 12px;

        }


        /* =====================================================
           DATE
        ===================================================== */

        .exam-date {

            font-weight: bold;

            color: #17365d;

        }


        /* =====================================================
           VENUE
        ===================================================== */

        .venue {

            color: #4a6078;

        }


        /* =====================================================
           ACTIONS
        ===================================================== */

        .action-link {

            display: inline-block;

            padding: 7px 11px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

            margin-right: 5px;

        }


        .edit-link {

            background: #e8f1ff;

            color: #0b3d91;

        }


        .edit-link:hover {

            background: #d7e7ff;

        }


        .delete-link {

            background: #fdecec;

            color: #dc3545;

        }


        .delete-link:hover {

            background: #f9d7da;

        }


        /* =====================================================
           EMPTY STATE
        ===================================================== */

        .empty-state {

            text-align: center;

            padding: 50px 20px;

            color: #718096;

        }


        .empty-icon {

            font-size: 40px;

            margin-bottom: 15px;

        }


        .empty-state h3 {

            color: #17365d;

            margin-bottom: 8px;

        }


        .empty-state p {

            font-size: 14px;

        }


        /* =====================================================
           BACK BUTTON
        ===================================================== */

        .back-container {

            margin-top: 25px;

            text-align: left;

        }


        .back-button {

            display: inline-block;

            padding: 10px 18px;

            background: white;

            border: 1px solid #dce5ef;

            color: #0b3d91;

            text-decoration: none;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                border-color 0.2s ease;

        }


        .back-button:hover {

            background: #f0f6ff;

            border-color: #0b3d91;

        }


        /* =====================================================
           MOBILE
        ===================================================== */

        @media (max-width: 700px) {

            .page-container {

                padding: 20px 12px 40px;

            }


            .page-header {

                padding: 22px;

            }


            .page-header h1 {

                font-size: 24px;

            }


            .content-card {

                padding: 20px;

            }


            .section-header {

                flex-direction: column;

                align-items: flex-start;

            }


            .add-button {

                width: 100%;

                text-align: center;

            }


            .user-info {

                flex-direction: column;

                align-items: flex-start;

            }


        }

    </style>

</head>


<body>


<?php include("../menu.php"); ?>


<div class="page-container">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <div class="page-header">

        <h1>
            Examinations
        </h1>

        <p>
            View and manage examinations available in the
            Online Exam Registration System.
        </p>


        <div class="user-info">

            <div class="user-details">

                Welcome,
                <strong>
                    <?php
                    echo htmlspecialchars($_SESSION['user']);
                    ?>
                </strong>

            </div>


            <div class="role-badge">

                <?php
                echo htmlspecialchars(
                    ucfirst($_SESSION['role'])
                );
                ?>

            </div>

        </div>

    </div>



    <!-- =====================================================
         EXAMINATIONS CONTENT
    ====================================================== -->

    <div class="content-card">


        <div class="section-header">

            <div>

                <h2>
                    Available Examinations
                </h2>

                <p>
                    Examination schedules, courses, venues
                    and registration deadlines.
                </p>

            </div>


            <?php if ($_SESSION['role'] == "admin") { ?>

                <a
                    href="add_exam.php"
                    class="add-button"
                >
                    + Create New Examination
                </a>

            <?php } ?>

        </div>



        <?php

        if (!$result) {

            echo "<div class='empty-state'>";

            echo "<div class='empty-icon'>⚠️</div>";

            echo "<h3>Unable to load examinations</h3>";

            echo "<p>"
                 . htmlspecialchars(mysqli_error($conn))
                 . "</p>";

            echo "</div>";

        }

        elseif (mysqli_num_rows($result) > 0) {

        ?>


        <!-- =================================================
             TABLE
        ================================================== -->

        <div class="table-wrapper">

            <table class="exam-table">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Exam Code</th>

                        <th>Exam Name</th>

                        <th>Course</th>

                        <th>Exam Date</th>

                        <th>Venue</th>

                        <th>Registration Deadline</th>


                        <?php if ($_SESSION['role'] == "admin") { ?>

                            <th>Actions</th>

                        <?php } ?>

                    </tr>

                </thead>


                <tbody>


                <?php

                while ($row = mysqli_fetch_assoc($result)) {

                ?>

                    <tr>


                        <!-- ID -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['id']
                            );

                            ?>

                        </td>



                        <!-- EXAM CODE -->

                        <td>

                            <span class="exam-code">

                                <?php

                                echo htmlspecialchars(
                                    $row['exam_code']
                                );

                                ?>

                            </span>

                        </td>



                        <!-- EXAM NAME -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['exam_name']
                            );

                            ?>

                        </td>



                        <!-- COURSE -->

                        <td>

                            <span class="course-code">

                                <?php

                                echo htmlspecialchars(
                                    $row['course_code']
                                );

                                ?>

                            </span>


                            <span class="course-name">

                                <?php

                                echo htmlspecialchars(
                                    $row['course_name']
                                );

                                ?>

                            </span>

                        </td>



                        <!-- EXAM DATE -->

                        <td>

                            <span class="exam-date">

                                <?php

                                echo htmlspecialchars(
                                    $row['exam_date']
                                );

                                ?>

                            </span>

                        </td>



                        <!-- VENUE -->

                        <td>

                            <span class="venue">

                                <?php

                                echo htmlspecialchars(
                                    $row['venue']
                                );

                                ?>

                            </span>

                        </td>



                        <!-- REGISTRATION DEADLINE -->

                        <td>

                            <?php

                            echo htmlspecialchars(
                                $row['registration_deadline']
                            );

                            ?>

                        </td>



                        <!-- ADMIN ACTIONS -->

                        <?php if ($_SESSION['role'] == "admin") { ?>

                        <td>

                            <a
                                href="edit_exam.php?id=<?php echo $row['id']; ?>"
                                class="action-link edit-link"
                            >
                                Edit
                            </a>


                            <a
                                href="delete_exam.php?id=<?php echo $row['id']; ?>"
                                class="action-link delete-link"
                                onclick="return confirm('Are you sure you want to delete this examination?');"
                            >
                                Delete
                            </a>

                        </td>

                        <?php } ?>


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


            <!-- =================================================
                 EMPTY STATE
            ================================================== -->

            <div class="empty-state">

                <div class="empty-icon">
                    📝
                </div>

                <h3>
                    No examinations found
                </h3>

                <p>
                    There are currently no examinations
                    available in the system.
                </p>

            </div>


        <?php

        }

        ?>


    </div>



    <!-- =====================================================
         BACK
    ====================================================== -->

    <div class="back-container">

        <a
            href="../dashboard.php"
            class="back-button"
        >
            ← Back to Dashboard
        </a>

    </div>


</div>


</body>

</html>


<?php

mysqli_close($conn);

?>