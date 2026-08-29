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
// 2. ONLY ADMIN CAN DELETE EXAMS
// ======================================================

if ($_SESSION['role'] != "admin") {
    die("Access Denied");
}


// ======================================================
// 3. CONNECT TO DATABASE
// ======================================================

include("../db.php");


// ======================================================
// 4. CHECK EXAM ID
// ======================================================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid examination ID.");
}

$id = (int)$_GET['id'];


// ======================================================
// 5. CHECK THAT THE EXAM EXISTS
// ======================================================

$stmt = $conn->prepare(
    "SELECT id, exam_code, exam_name
     FROM exams
     WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    $stmt->close();
    $conn->close();

    die("Examination not found.");
}

$exam = $result->fetch_assoc();

$stmt->close();


// ======================================================
// 6. DELETE THE EXAM
// ======================================================

$stmt = $conn->prepare(
    "DELETE FROM exams
     WHERE id = ?"
);

$stmt->bind_param("i", $id);


// ======================================================
// 7. EXECUTE DELETE
// ======================================================

$delete_success = $stmt->execute();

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
        Delete Examination - Online Exam Registration System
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

            padding: 20px 40px;

            box-shadow:
                0 3px 10px rgba(0, 0, 0, 0.15);

        }


        .header-title {

            font-size: 21px;

            font-weight: bold;

            letter-spacing: 0.5px;

        }


        .header-subtitle {

            margin-top: 5px;

            font-size: 13px;

            opacity: 0.9;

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

            padding: 50px 20px;

        }


        /* =========================================
           RESULT CARD
        ========================================= */

        .result-card {

            width: 100%;

            max-width: 650px;

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 40px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(
                    0,
                    0,
                    0,
                    0.08
                );

        }


        /* =========================================
           SUCCESS ICON
        ========================================= */

        .success-icon {

            width: 65px;

            height: 65px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #e8f8f4;

            color: #198754;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;

            font-weight: bold;

        }


        /* =========================================
           ERROR ICON
        ========================================= */

        .error-icon {

            width: 65px;

            height: 65px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fdecec;

            color: #dc3545;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;

            font-weight: bold;

        }


        /* =========================================
           HEADINGS
        ========================================= */

        .result-card h2 {

            color: #123b70;

            font-size: 26px;

            margin-bottom: 12px;

        }


        .result-card p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 8px;

        }


        /* =========================================
           EXAM DETAILS
        ========================================= */

        .exam-details {

            margin: 25px 0;

            padding: 20px;

            background: #f4f8fc;

            border: 1px solid #dce5ef;

            border-radius: 8px;

            text-align: left;

        }


        .exam-details p {

            margin-bottom: 8px;

        }


        .exam-details p:last-child {

            margin-bottom: 0;

        }


        .exam-details strong {

            color: #17365d;

        }


        /* =========================================
           BUTTON
        ========================================= */

        .button {

            display: inline-block;

            padding: 12px 24px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .button:hover {

            background: #082b66;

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

                padding: 17px 20px;

            }


            .header-title {

                font-size: 17px;

            }


            .main {

                padding: 30px 15px;

            }


            .result-card {

                padding: 30px 20px;

            }


            .result-card h2 {

                font-size: 22px;

            }

        }

    </style>

</head>


<body>


    <!-- =========================================
         HEADER
    ========================================== -->

    <header class="header">

        <div class="header-title">
            ONLINE EXAM REGISTRATION SYSTEM
        </div>

        <div class="header-subtitle">
            Examination Management Portal
        </div>

    </header>


    <!-- =========================================
         MAIN
    ========================================== -->

    <main class="main">

        <div class="result-card">


            <?php if ($delete_success) { ?>


                <!-- =================================
                     SUCCESS
                ================================== -->

                <div class="success-icon">
                    ✓
                </div>

                <h2>
                    Examination Deleted Successfully!
                </h2>

                <p>
                    The examination has been successfully
                    removed from the system.
                </p>


                <div class="exam-details">

                    <p>
                        <strong>Exam Code:</strong>
                        <?php
                        echo htmlspecialchars(
                            $exam['exam_code']
                        );
                        ?>
                    </p>

                    <p>
                        <strong>Exam Name:</strong>
                        <?php
                        echo htmlspecialchars(
                            $exam['exam_name']
                        );
                        ?>
                    </p>

                </div>


                <a
                    href="view_exams.php"
                    class="button"
                >
                    ← Back to Examinations
                </a>


            <?php } else { ?>


                <!-- =================================
                     ERROR
                ================================== -->

                <div class="error-icon">
                    !
                </div>

                <h2>
                    Failed to Delete Examination
                </h2>

                <p>
                    The examination could not be deleted.
                </p>

                <div class="exam-details">

                    <p>
                        <strong>Error:</strong>
                        <?php
                        echo htmlspecialchars(
                            $stmt->error
                        );
                        ?>
                    </p>

                </div>


                <a
                    href="view_exams.php"
                    class="button"
                >
                    ← Back to Examinations
                </a>


            <?php } ?>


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

// ======================================================
// 8. CLOSE CONNECTION
// ======================================================

$stmt->close();

$conn->close();

?>