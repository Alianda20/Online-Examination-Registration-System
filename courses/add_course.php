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
        Add Course - Online Exam Registration System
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

            max-width: 850px;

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
           FORM CARD
        ========================================= */

        .form-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 35px;

            box-shadow:
                0 6px 20px rgba(0, 0, 0, 0.06);

        }


        .form-card h2 {

            color: #123b70;

            font-size: 20px;

            margin-bottom: 8px;

        }


        .form-description {

            color: #718096;

            font-size: 14px;

            margin-bottom: 25px;

        }


        /* =========================================
           FORM GROUP
        ========================================= */

        .form-group {

            margin-bottom: 22px;

        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #17365d;

            font-size: 13px;

            font-weight: bold;

        }


        .required {

            color: #b33a3a;

        }


        /* =========================================
           INPUTS
        ========================================= */

        .form-control {

            width: 100%;

            padding: 13px 14px;

            border: 1px solid #cbd5e1;

            border-radius: 6px;

            font-size: 14px;

            color: #17365d;

            background: #ffffff;

            outline: none;

            transition: 0.2s;

        }


        .form-control:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px rgba(
                    11,
                    61,
                    145,
                    0.10
                );

        }


        .form-control::placeholder {

            color: #9aa7b5;

        }


        .input-help {

            display: block;

            margin-top: 7px;

            color: #7b8794;

            font-size: 12px;

        }


        /* =========================================
           FORM ACTIONS
        ========================================= */

        .form-actions {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #e5eaf0;

        }


        .submit-button {

            border: none;

            background: #0b3d91;

            color: white;

            padding: 13px 22px;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;

        }


        .submit-button:hover {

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


        .cancel-button {

            display: inline-block;

            padding: 12px 20px;

            background: #f1f5f9;

            color: #52677e;

            text-decoration: none;

            border: 1px solid #d5dde7;

            border-radius: 6px;

            font-size: 13px;

            font-weight: bold;

            transition: 0.2s;

        }


        .cancel-button:hover {

            background: #e2e8f0;

        }


        /* =========================================
           BOTTOM LINK
        ========================================= */

        .bottom-actions {

            margin-top: 25px;

            text-align: center;

        }


        .view-link {

            display: inline-block;

            color: #0b3d91;

            text-decoration: none;

            font-size: 13px;

            font-weight: bold;

        }


        .view-link:hover {

            text-decoration: underline;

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

        @media (max-width: 600px) {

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


            .form-card {

                padding: 25px 20px;

            }


            .form-actions {

                flex-direction: column;

                align-items: stretch;

            }


            .submit-button,
            .cancel-button {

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

<div class="page-container">


    <!-- PAGE HEADING -->

    <section class="page-heading">

        <div class="heading-icon">
            📚
        </div>

        <div>

            <h1>
                Add New Course
            </h1>

            <p>
                Create a new course that can be
                associated with examinations and students.
            </p>

        </div>

    </section>



    <!-- =====================================
         FORM
    ====================================== -->

    <section class="form-card">

        <h2>
            Course Information
        </h2>

        <p class="form-description">
            Enter the details of the course below.
        </p>


        <form
            action="save_course.php"
            method="POST"
        >


            <!-- COURSE CODE -->

            <div class="form-group">

                <label for="course_code">

                    Course Code

                    <span class="required">
                        *
                    </span>

                </label>


                <input
                    type="text"
                    id="course_code"
                    name="course_code"
                    class="form-control"
                    placeholder="e.g. BIT101"
                    required
                >


                <small class="input-help">
                    Enter the official code assigned
                    to the course.
                </small>

            </div>



            <!-- COURSE NAME -->

            <div class="form-group">

                <label for="course_name">

                    Course Name

                    <span class="required">
                        *
                    </span>

                </label>


                <input
                    type="text"
                    id="course_name"
                    name="course_name"
                    class="form-control"
                    placeholder="e.g. Web Development"
                    required
                >


                <small class="input-help">
                    Enter the full name of the course.
                </small>

            </div>



            <!-- ACTIONS -->

            <div class="form-actions">


                <button
                    type="submit"
                    class="submit-button"
                >
                    + Add Course
                </button>


                <a
                    href="view_courses.php"
                    class="cancel-button"
                >
                    Cancel
                </a>


            </div>


        </form>

    </section>



    <!-- VIEW COURSES -->

    <div class="bottom-actions">

        <a
            href="view_courses.php"
            class="view-link"
        >
            ← View All Courses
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