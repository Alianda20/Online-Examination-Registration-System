<?php

session_start();

// Make sure the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

// Only students can register for examinations
if ($_SESSION['role'] != "student") {
    die("Access Denied");
}

include("../db.php");

// Get available examinations
$sql = "SELECT * FROM exams
        WHERE registration_deadline >= CURDATE()
        ORDER BY exam_date ASC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Examination Registration - Online Exam Registration System</title>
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

            display: flex;

            justify-content: center;

            align-items: flex-start;

            padding: 45px 20px;

        }


        /* =========================================
           CARD
        ========================================= */

        .registration-card {

            width: 100%;

            max-width: 850px;

            background: white;

            border-radius: 12px;

            padding: 40px;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);

        }


        /* =========================================
           PAGE HEADER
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

            font-size: 28px;

            color: #123b70;

            margin-bottom: 10px;

        }


        .page-heading p {

            color: #65788e;

            font-size: 14px;

            line-height: 1.6;

        }


        /* =========================================
           WELCOME BOX
        ========================================= */

        .welcome-box {

            background: #f4f8ff;

            border: 1px solid #dce8f7;

            border-radius: 8px;

            padding: 18px 20px;

            margin-bottom: 30px;

        }


        .welcome-box p {

            color: #52677e;

            font-size: 14px;

            line-height: 1.6;

        }


        .welcome-box strong {

            color: #0b3d91;

        }


        /* =========================================
           SECTION TITLE
        ========================================= */

        .section-title {

            color: #123b70;

            font-size: 19px;

            margin-bottom: 8px;

        }


        .section-description {

            color: #718096;

            font-size: 14px;

            margin-bottom: 20px;

            line-height: 1.6;

        }


        /* =========================================
           FORM
        ========================================= */

        .form-group {

            margin-bottom: 22px;

        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            font-size: 14px;

            font-weight: 600;

            color: #314b68;

        }


        .form-group select {

            width: 100%;

            padding: 14px;

            border: 1px solid #cbd5df;

            border-radius: 7px;

            background: white;

            color: #314b68;

            font-size: 14px;

            outline: none;

            cursor: pointer;

            transition: 0.2s;

        }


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
           INFORMATION BOX
        ========================================= */

        .info-box {

            background: #f8fafc;

            border-left: 4px solid #0b3d91;

            padding: 15px 18px;

            margin-bottom: 25px;

            border-radius: 4px;

        }


        .info-box p {

            font-size: 13px;

            color: #65788e;

            line-height: 1.6;

        }


        /* =========================================
           BUTTONS
        ========================================= */

        .button-container {

            display: flex;

            gap: 15px;

            margin-top: 10px;

        }


        .register-button {

            flex: 1;

            padding: 14px;

            border: none;

            border-radius: 6px;

            background: #0b3d91;

            color: white;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            transition: all 0.25s ease;

        }


        .register-button:hover {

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


        .back-button {

            flex: 1;

            padding: 13px;

            border: 1px solid #0b3d91;

            border-radius: 6px;

            background: white;

            color: #0b3d91;

            text-align: center;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition: 0.25s;

        }


        .back-button:hover {

            background: #edf4ff;

            transform: translateY(-2px);

        }


        /* =========================================
           NO EXAMINATIONS
        ========================================= */

        .no-exams {

            text-align: center;

            padding: 35px 20px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 8px;

        }


        .no-exams-icon {

            font-size: 35px;

            margin-bottom: 12px;

        }


        .no-exams h3 {

            color: #40566f;

            font-size: 18px;

            margin-bottom: 8px;

        }


        .no-exams p {

            color: #718096;

            font-size: 14px;

            line-height: 1.5;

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

        @media (max-width: 600px) {

            .header {

                padding: 16px 20px;

            }


            .header-title {

                font-size: 16px;

            }


            .main {

                padding: 25px 15px;

            }


            .registration-card {

                padding: 25px 20px;

            }


            .page-heading h1 {

                font-size: 24px;

            }


            .button-container {

                flex-direction: column;

            }


            .register-button,
            .back-button {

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

        <div class="registration-card">


            <!-- =========================================
                 PAGE HEADING
            ========================================== -->

            <div class="page-heading">

                <div class="page-icon">
                    📝
                </div>

                <h1>
                    Examination Registration
                </h1>

                <p>
                    Register for an available examination
                    through the online examination portal.
                </p>

            </div>



            <!-- =========================================
                 WELCOME
            ========================================== -->

            <div class="welcome-box">

                <p>

                    Welcome,
                    <strong>
                        <?php
                        echo htmlspecialchars($_SESSION['user']);
                        ?>
                    </strong>

                    <br>

                    Please select the examination you would
                    like to register for from the list below.

                </p>

            </div>



            <?php

            if (mysqli_num_rows($result) > 0) {

            ?>


                <!-- =========================================
                     AVAILABLE EXAMINATIONS
                ========================================== -->

                <h2 class="section-title">
                    Available Examinations
                </h2>

                <p class="section-description">

                    Select an examination below to submit
                    your registration.

                </p>


                <form
                    action="save_registration.php"
                    method="POST"
                >


                    <div class="form-group">

                        <label for="exam_id">
                            Select Examination
                        </label>

                        <select
                            name="exam_id"
                            id="exam_id"
                            required
                        >

                            <option value="">
                                -- Select Examination --
                            </option>


                            <?php

                            while ($row = mysqli_fetch_assoc($result)) {

                            ?>

                                <option
                                    value="<?php echo $row['id']; ?>"
                                >

                                    <?php

                                    echo htmlspecialchars(
                                        $row['exam_code']
                                    )
                                    . " - "
                                    . htmlspecialchars(
                                        $row['exam_name']
                                    )
                                    . " | Date: "
                                    . htmlspecialchars(
                                        $row['exam_date']
                                    )
                                    . " | Venue: "
                                    . htmlspecialchars(
                                        $row['venue']
                                    );

                                    ?>

                                </option>


                            <?php

                            }

                            ?>

                        </select>

                    </div>



                    <!-- =========================================
                         INFORMATION
                    ========================================== -->

                    <div class="info-box">

                        <p>

                            <strong>Important:</strong>
                            Please ensure that you select the
                            correct examination before submitting
                            your registration.

                        </p>

                    </div>



                    <!-- =========================================
                         BUTTONS
                    ========================================== -->

                    <div class="button-container">

                        <button
                            type="submit"
                            class="register-button"
                        >
                            📝 Register for Examination
                        </button>


                        <a
                            href="../dashboard.php"
                            class="back-button"
                        >
                            ← Back to Dashboard
                        </a>

                    </div>


                </form>


            <?php

            } else {

            ?>


                <!-- =========================================
                     NO EXAMINATIONS
                ========================================== -->

                <div class="no-exams">

                    <div class="no-exams-icon">
                        📭
                    </div>

                    <h3>
                        No Examinations Available
                    </h3>

                    <p>

                        There are currently no examinations
                        available for registration.

                        <br>

                        Please check again later.

                    </p>

                </div>


                <div
                    class="button-container"
                    style="margin-top: 25px;"
                >

                    <a
                        href="../dashboard.php"
                        class="back-button"
                    >
                        ← Back to Dashboard
                    </a>

                </div>


            <?php

            }

            ?>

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