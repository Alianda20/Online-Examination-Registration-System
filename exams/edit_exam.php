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


// Check exam ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid examination ID.");
}

$id = (int) $_GET['id'];


// Get examination details
$stmt = $conn->prepare(
    "SELECT id, exam_code, exam_name, course_id,
            exam_date, venue, registration_deadline
     FROM exams
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Examination not found.");
}

$exam = $result->fetch_assoc();

$stmt->close();


// Get all courses
$course_stmt = $conn->prepare(
    "SELECT id, course_code, course_name
     FROM courses
     ORDER BY course_name ASC"
);

$course_stmt->execute();

$courses = $course_stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <title>Edit Examination - Online Exam Registration System</title>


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

            padding: 45px 20px;

        }


        /* =========================================
           FORM CARD
        ========================================= */

        .form-card {

            width: 100%;

            max-width: 650px;

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 40px;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);

        }


        /* =========================================
           TITLE
        ========================================= */

        .form-card h1 {

            color: #123b70;

            font-size: 28px;

            margin-bottom: 8px;

        }


        .form-description {

            color: #718096;

            font-size: 14px;

            line-height: 1.6;

            margin-bottom: 30px;

        }


        /* =========================================
           FORM GROUP
        ========================================= */

        .form-group {

            margin-bottom: 20px;

        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #17365d;

            font-size: 14px;

            font-weight: bold;

        }


        /* =========================================
           INPUTS
        ========================================= */

        .form-group input,
        .form-group select {

            width: 100%;

            padding: 13px 14px;

            border: 1px solid #cbd5e1;

            border-radius: 7px;

            font-size: 14px;

            color: #17365d;

            background: white;

            outline: none;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;

        }


        .form-group input:focus,
        .form-group select:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px rgba(
                    11,
                    61,
                    145,
                    0.10
                );

        }


        /* =========================================
           BUTTONS
        ========================================= */

        .button-row {

            display: flex;

            gap: 12px;

            margin-top: 30px;

        }


        .update-button {

            flex: 1;

            padding: 13px 20px;

            border: none;

            border-radius: 7px;

            background: #0b3d91;

            color: white;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            text-align: center;

            text-decoration: none;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .update-button:hover {

            background: #082b66;

            transform: translateY(-2px);

        }


        .cancel-button {

            flex: 1;

            padding: 13px 20px;

            border-radius: 7px;

            background: #eef2f7;

            color: #17365d;

            font-size: 14px;

            font-weight: bold;

            text-align: center;

            text-decoration: none;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .cancel-button:hover {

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


            .form-card {

                padding: 25px 20px;

            }


            .form-card h1 {

                font-size: 24px;

            }


            .button-row {

                flex-direction: column;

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

        <div class="form-card">


            <h1>
                Edit Examination
            </h1>


            <p class="form-description">

                Update the examination details below.
                Make sure all information is correct before
                saving the changes.

            </p>


            <form action="update_exam.php" method="POST">


                <!-- Hidden Exam ID -->

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo htmlspecialchars($exam['id']); ?>"
                >


                <!-- Exam Code -->

                <div class="form-group">

                    <label for="exam_code">
                        Exam Code
                    </label>

                    <input
                        type="text"
                        id="exam_code"
                        name="exam_code"
                        value="<?php echo htmlspecialchars($exam['exam_code']); ?>"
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
                        value="<?php echo htmlspecialchars($exam['exam_name']); ?>"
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

                                <?php
                                if ($course['id'] == $exam['course_id']) {
                                    echo "selected";
                                }
                                ?>
                            >

                                <?php

                                echo htmlspecialchars(
                                    $course['course_code']
                                    . " - "
                                    . $course['course_name']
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
                        value="<?php echo htmlspecialchars($exam['exam_date']); ?>"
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
                        value="<?php echo htmlspecialchars($exam['venue']); ?>"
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

                        value="<?php
                            echo date(
                                'Y-m-d\TH:i',
                                strtotime(
                                    $exam['registration_deadline']
                                )
                            );
                        ?>"

                        required
                    >

                </div>



                <!-- BUTTONS -->

                <div class="button-row">

                    <button
                        type="submit"
                        class="update-button"
                    >
                        Update Examination
                    </button>

                    <a
                        href="view_exams.php"
                        class="cancel-button"
                    >
                        Cancel
                    </a>

                </div>

            </form>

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

$course_stmt->close();

$conn->close();

?>