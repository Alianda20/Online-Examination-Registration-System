<?php

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    die("Access Denied. Only administrators can create exams.");
}

include("../db.php");

// Get available courses
$stmt = $conn->prepare(
    "SELECT id, course_name
     FROM courses
     ORDER BY course_name"
);

$stmt->execute();

$courses = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Create Examination - Online Exam Registration System</title>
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

        }


        /* =========================================
           PAGE HEADER
        ========================================= */

        .page-header {

            background: linear-gradient(
                135deg,
                #0b3d91,
                #082b66
            );

            color: white;

            padding: 20px 40px;

            box-shadow:
                0 3px 10px rgba(0, 0, 0, 0.15);

        }


        .page-header h1 {

            font-size: 21px;

            letter-spacing: 0.5px;

        }


        .page-header p {

            margin-top: 5px;

            font-size: 13px;

            opacity: 0.9;

        }


        /* =========================================
           MAIN
        ========================================= */

        .main {

            width: 100%;

            display: flex;

            justify-content: center;

            padding: 40px 20px;

        }


        /* =========================================
           FORM CARD
        ========================================= */

        .form-card {

            width: 100%;

            max-width: 700px;

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 35px 40px;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.08);

        }


        /* =========================================
           FORM HEADER
        ========================================= */

        .form-header {

            margin-bottom: 30px;

            padding-bottom: 20px;

            border-bottom: 1px solid #e2e8f0;

        }


        .form-header h2 {

            color: #123b70;

            font-size: 26px;

            margin-bottom: 8px;

        }


        .form-header p {

            color: #718096;

            font-size: 14px;

            line-height: 1.6;

        }


        /* =========================================
           FORM GROUP
        ========================================= */

        .form-group {

            margin-bottom: 20px;

        }


        /* =========================================
           LABELS
        ========================================= */

        label {

            display: block;

            margin-bottom: 8px;

            color: #17365d;

            font-size: 14px;

            font-weight: bold;

        }


        /* =========================================
           INPUTS AND SELECT
        ========================================= */

        input[type="text"],
        input[type="date"],
        input[type="datetime-local"],
        select {

            width: 100%;

            padding: 12px 14px;

            border: 1px solid #cbd5e1;

            border-radius: 6px;

            background: #ffffff;

            color: #17365d;

            font-size: 14px;

            outline: none;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;

        }


        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="datetime-local"]:focus,
        select:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px rgba(
                    11,
                    61,
                    145,
                    0.10
                );

        }


        input::placeholder {

            color: #9aa7b5;

        }


        /* =========================================
           SUBMIT BUTTON
        ========================================= */

        .submit-button {

            width: 100%;

            padding: 13px 20px;

            border: none;

            border-radius: 6px;

            background: #0b3d91;

            color: white;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .submit-button:hover {

            background: #082b66;

            transform: translateY(-2px);

        }


        /* =========================================
           BACK LINK
        ========================================= */

        .form-footer {

            margin-top: 25px;

            padding-top: 20px;

            border-top: 1px solid #e2e8f0;

            text-align: center;

        }


        .back-link {

            display: inline-block;

            color: #0b3d91;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

        }


        .back-link:hover {

            text-decoration: underline;

        }


        /* =========================================
           FOOTER
        ========================================= */

        .footer {

            text-align: center;

            padding: 17px;

            margin-top: 20px;

            background: white;

            border-top: 1px solid #e0e6ed;

            color: #718096;

            font-size: 13px;

        }


        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 700px) {

            .page-header {

                padding: 17px 20px;

            }


            .page-header h1 {

                font-size: 17px;

            }


            .main {

                padding: 25px 15px;

            }


            .form-card {

                padding: 25px 20px;

            }


            .form-header h2 {

                font-size: 23px;

            }

        }

    </style>

</head>


<body>


    <!-- =========================================
         HEADER
    ========================================== -->

    <header class="page-header">

        <h1>
            ONLINE EXAM REGISTRATION SYSTEM
        </h1>

        <p>
            Examination Management Portal
        </p>

    </header>


    <!-- =========================================
         MAIN
    ========================================== -->

    <main class="main">

        <div class="form-card">


            <!-- FORM HEADER -->

            <div class="form-header">

                <h2>
                    Create New Examination
                </h2>

                <p>
                    Enter the examination details below
                    to create a new examination for students.
                </p>

            </div>


            <!-- FORM -->

            <form action="save_exam.php" method="POST">


                <!-- Exam Code -->

                <div class="form-group">

                    <label for="exam_code">
                        Exam Code
                    </label>

                    <input
                        type="text"
                        id="exam_code"
                        name="exam_code"
                        placeholder="e.g. WEBDEV2026"
                        required
                    >

                </div>


                <!-- Exam Name -->

                <div class="form-group">

                    <label for="exam_name">
                        Exam Name
                    </label>

                    <input
                        type="text"
                        id="exam_name"
                        name="exam_name"
                        placeholder="e.g. Web Development CAT 1"
                        required
                    >

                </div>


                <!-- Course -->

                <div class="form-group">

                    <label for="course_id">
                        Course
                    </label>

                    <select
                        id="course_id"
                        name="course_id"
                        required
                    >

                        <option value="">
                            -- Select Course --
                        </option>

                        <?php while ($course = $courses->fetch_assoc()) { ?>

                            <option
                                value="<?php echo $course['id']; ?>"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $course['course_name']
                                );
                                ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- Exam Date -->

                <div class="form-group">

                    <label for="exam_date">
                        Examination Date
                    </label>

                    <input
                        type="date"
                        id="exam_date"
                        name="exam_date"
                        required
                    >

                </div>


                <!-- Venue -->

                <div class="form-group">

                    <label for="venue">
                        Examination Venue
                    </label>

                    <input
                        type="text"
                        id="venue"
                        name="venue"
                        placeholder="e.g. Computer Lab 1"
                        required
                    >

                </div>


                <!-- Registration Deadline -->

                <div class="form-group">

                    <label for="registration_deadline">
                        Registration Deadline
                    </label>

                    <input
                        type="datetime-local"
                        id="registration_deadline"
                        name="registration_deadline"
                        required
                    >

                </div>


                <!-- Submit -->

                <button
                    type="submit"
                    class="submit-button"
                >
                    Create Examination
                </button>


            </form>


            <!-- FOOTER LINKS -->

            <div class="form-footer">

                <a
                    href="view_exams.php"
                    class="back-link"
                >
                    ← View Examinations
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