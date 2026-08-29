<?php

session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../../login.php");
    exit();
}

// Only administrators can approve registrations
if ($_SESSION['role'] != "admin") {
    die("Access Denied");
}

include("../../db.php");


// Check if registration ID was provided
if (!isset($_GET['id'])) {

    $error_title = "Registration ID Missing";

    $error_message =
        "No registration ID was provided. Please return to the registrations page and try again.";

    $error_type = "warning";

} else {

    $id = (int) $_GET['id'];


    // Update registration status to Approved
    $stmt = $conn->prepare(
        "UPDATE registrations
         SET status = 'Approved'
         WHERE id = ?"
    );

    $stmt->bind_param("i", $id);


    if ($stmt->execute()) {

        // Check whether a registration was actually updated
        if ($stmt->affected_rows > 0) {

            header("Location: view_registrations.php");
            exit();

        } else {

            $error_title = "Registration Not Updated";

            $error_message =
                "The registration was not found or has already been approved.";

            $error_type = "warning";

        }

    } else {

        $error_title = "Approval Failed";

        $error_message =
            "An error occurred while approving the registration.";

        $error_type = "error";

    }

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
        Registration Approval - Online Exam Registration System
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

            display: flex;

            flex-direction: column;

            color: #17365d;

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

            align-items: center;

            padding: 40px 20px;

        }


        /* =========================================
           RESULT CARD
        ========================================= */

        .result-card {

            width: 100%;

            max-width: 650px;

            background: white;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);

        }


        /* =========================================
           ICON
        ========================================= */

        .result-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 20px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

        }


        .warning-icon {

            background: #fff4d6;

        }


        .error-icon {

            background: #fdeaea;

        }


        /* =========================================
           TITLE
        ========================================= */

        .result-card h1 {

            font-size: 27px;

            color: #123b70;

            margin-bottom: 15px;

        }


        .result-card p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 25px;

        }


        /* =========================================
           MESSAGE BOX
        ========================================= */

        .message-box {

            padding: 18px;

            border-radius: 8px;

            margin-bottom: 25px;

            font-size: 14px;

            line-height: 1.6;

        }


        .warning-box {

            background: #fff8e8;

            border: 1px solid #f0dfb8;

            color: #735a22;

        }


        .error-box {

            background: #fff1f1;

            border: 1px solid #f0cccc;

            color: #943b3b;

        }


        /* =========================================
           BUTTON
        ========================================= */

        .back-button {

            display: inline-block;

            padding: 13px 24px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition: all 0.25s ease;

        }


        .back-button:hover {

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


            .result-card {

                padding: 30px 20px;

            }


            .result-card h1 {

                font-size: 23px;

            }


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

        <div class="result-card">


            <?php if ($error_type == "warning") { ?>


                <div class="result-icon warning-icon">
                    ⚠️
                </div>


                <h1>

                    <?php
                    echo htmlspecialchars($error_title);
                    ?>

                </h1>


                <div class="message-box warning-box">

                    <?php
                    echo htmlspecialchars($error_message);
                    ?>

                </div>


            <?php } else { ?>


                <div class="result-icon error-icon">
                    ✕
                </div>


                <h1>

                    <?php
                    echo htmlspecialchars($error_title);
                    ?>

                </h1>


                <div class="message-box error-box">

                    <?php
                    echo htmlspecialchars($error_message);
                    ?>

                </div>


            <?php } ?>


            <a
                href="view_registrations.php"
                class="back-button"
            >
                ← Back to Registrations
            </a>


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

if (isset($stmt)) {
    $stmt->close();
}

mysqli_close($conn);

?>