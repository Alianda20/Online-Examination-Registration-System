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

// Retrieve all courses
$stmt = $conn->prepare(
    "SELECT id, course_code, course_name, created_at
     FROM courses
     ORDER BY id DESC"
);

$stmt->execute();

$result = $stmt->get_result();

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
        Manage Courses - Online Exam Registration System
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

            width: 100%;

            padding: 40px 20px;

        }


        .page-container {

            width: 100%;

            max-width: 1100px;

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

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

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
           ADD COURSE BUTTON
        ========================================= */

        .add-button {

            display: inline-block;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            padding: 12px 20px;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            white-space: nowrap;

            transition: 0.2s;

        }


        .add-button:hover {

            background: #082f72;

            transform: translateY(-2px);

            box-shadow:
                0 5px 12px rgba(
                    11,
                    61,
                    145,
                    0.25
                );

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
                0 6px 20px rgba(0, 0, 0, 0.06);

        }


        /* =========================================
           TABLE HEADER
        ========================================= */

        .table-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 20px;

        }


        .table-header h2 {

            color: #123b70;

            font-size: 20px;

        }


        .course-count {

            background: #e8f1ff;

            color: #0b3d91;

            padding: 7px 13px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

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

        .course-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 700px;

        }


        .course-table th {

            background: #0b3d91;

            color: white;

            padding: 14px;

            text-align: left;

            font-size: 13px;

        }


        .course-table td {

            padding: 14px;

            border-bottom: 1px solid #e5eaf0;

            font-size: 13px;

            color: #52677e;

            vertical-align: middle;

        }


        .course-table tbody tr {

            transition: 0.2s;

        }


        .course-table tbody tr:hover {

            background: #f7faff;

        }


        .course-table tbody tr:last-child td {

            border-bottom: none;

        }


        /* =========================================
           COURSE CODE
        ========================================= */

        .course-code {

            font-weight: bold;

            color: #0b3d91;

        }


        /* =========================================
           COURSE NAME
        ========================================= */

        .course-name {

            color: #17365d;

            font-weight: 600;

        }


        /* =========================================
           ID
        ========================================= */

        .course-id {

            color: #718096;

            font-size: 12px;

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

            transition: 0.2s;

            margin-right: 4px;

        }


        .edit-button {

            background: #e8f1ff;

            color: #0b3d91;

            border: 1px solid #ccddf5;

        }


        .edit-button:hover {

            background: #0b3d91;

            color: white;

        }


        .delete-button {

            background: #fdeaea;

            color: #a33a3a;

            border: 1px solid #f0cccc;

        }


        .delete-button:hover {

            background: #a33a3a;

            color: white;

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

            margin-bottom: 20px;

        }


        /* =========================================
           BOTTOM ACTION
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
           RESPONSIVE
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

                flex-direction: column;

                align-items: flex-start;

            }


            .page-heading h1 {

                font-size: 23px;

            }


            .add-button {

                width: 100%;

                text-align: center;

            }


            .table-card {

                padding: 18px;

            }


            .table-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 12px;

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
                📚
            </div>

            <div>

                <h1>
                    Manage Courses
                </h1>

                <p>
                    View, add, edit and manage courses
                    available in the examination system.
                </p>

            </div>

        </div>


        <a
            href="add_course.php"
            class="add-button"
        >
            + Add New Course
        </a>

    </section>



    <!-- =====================================
         COURSE TABLE
    ====================================== -->

    <section class="table-card">


        <div class="table-header">

            <h2>
                Course List
            </h2>


            <span class="course-count">

                <?php
                echo $result->num_rows;
                ?>

                Course(s)

            </span>

        </div>



        <?php

        if ($result->num_rows > 0) {

        ?>


            <div class="table-wrapper">

                <table class="course-table">

                    <thead>

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Course Code
                            </th>

                            <th>
                                Course Name
                            </th>

                            <th>
                                Created At
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php

                    while ($row = $result->fetch_assoc()) {

                    ?>

                        <tr>


                            <!-- ID -->

                            <td>

                                <span class="course-id">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['id']
                                    );
                                    ?>

                                </span>

                            </td>


                            <!-- COURSE CODE -->

                            <td>

                                <span class="course-code">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['course_code']
                                    );
                                    ?>

                                </span>

                            </td>


                            <!-- COURSE NAME -->

                            <td>

                                <span class="course-name">

                                    <?php
                                    echo htmlspecialchars(
                                        $row['course_name']
                                    );
                                    ?>

                                </span>

                            </td>


                            <!-- CREATED AT -->

                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $row['created_at']
                                );
                                ?>

                            </td>


                            <!-- ACTIONS -->

                            <td>


                                <a
                                    href="edit_course.php?id=<?php echo $row['id']; ?>"
                                    class="action-button edit-button"
                                >
                                    ✎ Edit
                                </a>


                                <a
                                    href="delete_course.php?id=<?php echo $row['id']; ?>"
                                    class="action-button delete-button"
                                    onclick="return confirm('Are you sure you want to delete this course?');"
                                >
                                    ✕ Delete
                                </a>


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
                    📚
                </div>

                <h3>
                    No Courses Found
                </h3>

                <p>
                    There are currently no courses
                    registered in the system.
                </p>


                <a
                    href="add_course.php"
                    class="add-button"
                >
                    + Add First Course
                </a>

            </div>


        <?php

        }

        ?>


    </section>



    <!-- BACK BUTTON -->

    <div class="bottom-actions">

        <a
            href="../dashboard.php"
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

$stmt->close();

$conn->close();

?>