<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {

    header("Location: login.php");

    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Online Exam Registration System</title>
   <link rel="icon"
          type="image/jpg"
          href="favicon.jpg">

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

            display: flex;

            justify-content: center;

            align-items: flex-start;

            padding: 45px 20px;

        }


        /* =========================================
           MAIN DASHBOARD CONTAINER
        ========================================= */

        .dashboard-card {

            width: 100%;

            max-width: 1100px;

            background: white;

            border-radius: 12px;

            padding: 40px;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);

        }


        /* =========================================
           WELCOME SECTION
        ========================================= */

        .welcome-section {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding-bottom: 30px;

            border-bottom: 1px solid #e2e8f0;

            margin-bottom: 30px;

        }


        .welcome-content h1 {

            font-size: 30px;

            color: #123b70;

            margin-bottom: 8px;

        }


        .welcome-content p {

            color: #65788e;

            font-size: 15px;

        }


        /* =========================================
           ROLE BADGE
        ========================================= */

        .role-badge {

            display: inline-block;

            padding: 9px 16px;

            border-radius: 20px;

            background: #e8f1ff;

            color: #0b3d91;

            font-size: 13px;

            font-weight: bold;

            text-transform: uppercase;

        }


        /* =========================================
           SECTION TITLE
        ========================================= */

        .section-title {

            color: #123b70;

            font-size: 24px;

            margin-bottom: 8px;

        }


        .section-description {

            color: #65788e;

            font-size: 14px;

            line-height: 1.6;

            margin-bottom: 25px;

        }


        /* =========================================
           ADMIN DASHBOARD GRID
        ========================================= */

        .dashboard-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 25px;

            margin-top: 25px;

        }


        /* =========================================
           ADMIN ACTION CARD
        ========================================= */

        .admin-card {

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 10px;

            padding: 25px;

            min-height: 245px;

            display: flex;

            flex-direction: column;

            justify-content: space-between;

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                border-color 0.2s ease;

        }


        .admin-card:hover {

            transform: translateY(-4px);

            border-color: #0b3d91;

            box-shadow:
                0 10px 25px rgba(
                    11,
                    61,
                    145,
                    0.12
                );

        }


        /* =========================================
           ADMIN CARD TITLE
        ========================================= */

        .admin-card h3 {

            color: #0d4599;

            font-size: 23px;

            margin-bottom: 15px;

        }


        /* =========================================
           ADMIN CARD DESCRIPTION
        ========================================= */

        .admin-card p {

            color: #55708f;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 25px;

        }


        /* =========================================
           ADMIN BUTTON
        ========================================= */

        .button {

            display: inline-block;

            width: fit-content;

            padding: 12px 20px;

            background: #10469b;

            color: white;

            text-decoration: none;

            font-size: 15px;

            font-weight: bold;

            border-radius: 7px;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .button:hover {

            background: #08377e;

            transform: translateY(-2px);

        }


        /* =========================================
           STUDENT ACTION GRID
        ========================================= */

        .action-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 20px;

        }


        /* =========================================
           STUDENT ACTION CARD
        ========================================= */

        .action-card {

            border: 1px solid #dce5ef;

            border-radius: 9px;

            padding: 25px;

            background: #ffffff;

            text-decoration: none;

            color: #17365d;

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease,
                border-color 0.2s ease;

        }


        .action-card:hover {

            transform: translateY(-3px);

            border-color: #0b3d91;

            box-shadow:
                0 8px 20px rgba(
                    11,
                    61,
                    145,
                    0.12
                );

        }


        /* =========================================
           STUDENT ICON
        ========================================= */

        .action-icon {

            width: 48px;

            height: 48px;

            border-radius: 8px;

            background: #e8f8f4;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 24px;

            margin-bottom: 15px;

        }


        .action-card h3 {

            font-size: 17px;

            color: #123b70;

            margin-bottom: 7px;

        }


        .action-card p {

            font-size: 13px;

            color: #718096;

            line-height: 1.5;

        }


        .action-arrow {

            display: block;

            margin-top: 15px;

            color: #0b3d91;

            font-size: 13px;

            font-weight: bold;

        }


        /* =========================================
           LOGOUT
        ========================================= */

        .logout-container {

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #e2e8f0;

            text-align: right;

        }


        .logout-button {

            display: inline-block;

            padding: 11px 22px;

            background: #dc3545;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .logout-button:hover {

            background: #b52a37;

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
           TABLET
        ========================================= */

        @media (max-width: 1050px) {

            .dashboard-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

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

                padding: 25px 15px;

            }


            .dashboard-card {

                padding: 25px 20px;

            }


            .welcome-section {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }


            .welcome-content h1 {

                font-size: 25px;

            }


            .dashboard-grid {

                grid-template-columns: 1fr;

            }


            .action-grid {

                grid-template-columns: 1fr;

            }


            .logout-container {

                text-align: center;

            }


            .logout-button {

                width: 100%;

                text-align: center;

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

    <div class="dashboard-card">


        <!-- =========================================
             WELCOME
        ========================================== -->

        <div class="welcome-section">

            <div class="welcome-content">

                <h1>

                    Welcome,
                    <?php
                    echo htmlspecialchars($_SESSION['user']);
                    ?>

                </h1>

                <p>
                    Welcome to your examination management portal.
                </p>

            </div>


            <div class="role-badge">

                <?php
                echo htmlspecialchars(
                    ucfirst($_SESSION['role'])
                );
                ?>

            </div>

        </div>



        <!-- =========================================
             ADMIN DASHBOARD
        ========================================== -->

        <?php if ($_SESSION['role'] === 'admin') { ?>


            <h2 class="section-title">
                Administrator Dashboard
            </h2>

            <p class="section-description">
                Manage students, courses, examinations,
                registrations and system reports.
            </p>


            <div class="dashboard-grid">


                <!-- Students -->

                <div class="admin-card">

                    <div>

                        <h3>
                            Students
                        </h3>

                        <p>
                            Manage student records and
                            registration information.
                        </p>

                    </div>

                    <a
                        href="students/view_students.php"
                        class="button"
                    >
                        Manage Students
                    </a>

                </div>



                <!-- Courses -->

                <div class="admin-card">

                    <div>

                        <h3>
                            Courses
                        </h3>

                        <p>
                            Add, edit and manage courses
                            available in the system.
                        </p>

                    </div>

                    <a
                        href="courses/view_courses.php"
                        class="button"
                    >
                        Manage Courses
                    </a>

                </div>



                <!-- Examinations -->

                <div class="admin-card">

                    <div>

                        <h3>
                            Examinations
                        </h3>

                        <p>
                            Create and manage examinations
                            available for students.
                        </p>

                    </div>

                    <a
                        href="exams/view_exams.php"
                        class="button"
                    >
                        Manage Examinations
                    </a>

                </div>



                <!-- Registrations -->

                <div class="admin-card">

                    <div>

                        <h3>
                            Registrations
                        </h3>

                        <p>
                            Review student examination
                            registration requests.
                        </p>

                    </div>

                    <a
                        href="admin/registrations/view_registrations.php"
                        class="button"
                    >
                        Manage Registrations
                    </a>

                </div>



                <!-- Reports -->

                <div class="admin-card">

                    <div>

                        <h3>
                            Reports
                        </h3>

                        <p>
                            View examination system
                            statistics and reports.
                        </p>

                    </div>

                    <a
                        href="admin/reports/reports.php"
                        class="button"
                    >
                        View Reports
                    </a>

                </div>


            </div>


        <?php } else { ?>


            <!-- =========================================
                 STUDENT DASHBOARD
            ========================================== -->

            <h2 class="section-title">
                Student Dashboard
            </h2>

            <p class="section-description">

                View available examinations and manage
                your examination registrations.

            </p>


            <div class="action-grid">


                <!-- Examinations -->

                <a
                    href="exams/view_exams.php"
                    class="action-card"
                >

                    <div class="action-icon">
                        📝
                    </div>

                    <h3>
                        View Examinations
                    </h3>

                    <p>
                        View examinations available for
                        registration and examination details.
                    </p>

                    <span class="action-arrow">
                        View Examinations →
                    </span>

                </a>



                <!-- My Registrations -->

                <a
                    href="registrations/my_registrations.php"
                    class="action-card"
                >

                    <div class="action-icon">
                        📋
                    </div>

                    <h3>
                        My Registrations
                    </h3>

                    <p>
                        View examinations you have
                        registered for.
                    </p>

                    <span class="action-arrow">
                        View Registrations →
                    </span>

                </a>


            </div>


        <?php } ?>



        <!-- =========================================
             LOGOUT
        ========================================== -->

        <div class="logout-container">

            <a
                href="logout.php"
                class="logout-button"
            >
                🚪 Logout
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