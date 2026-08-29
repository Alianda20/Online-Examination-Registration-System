<?php

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

// Only students can register for exams
if ($_SESSION['role'] != "student") {
    die("Access Denied");
}

include("../db.php");

// Check that the form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: add_registration.php");
    exit();
}

// Get the selected exam
$exam_id = $_POST['exam_id'];

// Get the logged-in student's ID
$email = $_SESSION['email'];

// Find the student using the logged-in user's email
$stmt = $conn->prepare(
    "SELECT id FROM students WHERE email = ?"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if (mysqli_num_rows($result) == 0) {
    die("Student record not found.");
}

$student = mysqli_fetch_assoc($result);

$student_id = $student['id'];

$stmt->close();


// Check whether the student has already registered for this exam
$check = $conn->prepare(
    "SELECT id FROM registrations
     WHERE student_id = ? AND exam_id = ?"
);

$check->bind_param("ii", $student_id, $exam_id);
$check->execute();

$check_result = $check->get_result();


// Already registered
if (mysqli_num_rows($check_result) > 0) {

    $check->close();
    mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Already Registered - Online Exam Registration System</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8fc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #17365d;
        }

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
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        .header-logo {
            font-size: 25px;
        }

        .header-title {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .result-card {
            width: 100%;
            max-width: 650px;
            background: white;
            border-radius: 12px;
            padding: 45px;
            text-align: center;
            border: 1px solid #dce5ef;
            box-shadow: 0 8px 30px rgba(0,0,0,0.10);
        }

        .result-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #fff4e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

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

        .warning-box {
            background: #fff8ed;
            border: 1px solid #f1dfbd;
            border-radius: 7px;
            padding: 15px;
            margin-bottom: 25px;
            color: #765b2b;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            margin: 5px;
            transition: 0.25s;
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
            border: 1px solid #0b3d91;
            color: #0b3d91;
            background: white;
        }

        .secondary-button:hover {
            background: #edf4ff;
            transform: translateY(-2px);
        }

        .footer {
            text-align: center;
            padding: 17px;
            background: white;
            border-top: 1px solid #e0e6ed;
            color: #718096;
            font-size: 13px;
        }

        @media (max-width: 600px) {

            .header {
                padding: 16px 20px;
            }

            .header-title {
                font-size: 16px;
            }

            .result-card {
                padding: 30px 20px;
            }

            .button {
                display: block;
                margin: 10px 0;
            }

        }

    </style>

</head>

<body>

    <header class="header">

        <div class="header-logo">
            🎓
        </div>

        <div class="header-title">
            ONLINE EXAM REGISTRATION SYSTEM
        </div>

    </header>


    <main class="main">

        <div class="result-card">

            <div class="result-icon">
                ⚠️
            </div>

            <h1>
                Already Registered
            </h1>

            <div class="warning-box">

                You have already registered for this examination.

            </div>

            <p>
                You cannot register for the same examination more than once.
            </p>

            <a
                href="add_registration.php"
                class="button primary-button"
            >
                📝 Examination Registration
            </a>

            <a
                href="../dashboard.php"
                class="button secondary-button"
            >
                ← Back to Dashboard
            </a>

        </div>

    </main>


    <footer class="footer">

        © 2026 Online Exam Registration System.
        All Rights Reserved.

    </footer>

</body>

</html>

<?php

    exit();

}


// Close duplicate check
$check->close();


// Register the student for the examination
$status = "Pending";

$stmt = $conn->prepare(
    "INSERT INTO registrations
    (student_id, exam_id, status)
    VALUES (?, ?, ?)"
);

$stmt->bind_param(
    "iis",
    $student_id,
    $exam_id,
    $status
);


// Execute the registration
if ($stmt->execute()) {

    $success = true;

} else {

    $success = false;

    $error_message = $stmt->error;

}


$stmt->close();

mysqli_close($conn);

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <title>
        <?php
        echo $success
            ? "Registration Successful"
            : "Registration Failed";
        ?>
        - Online Exam Registration System
    </title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            display: flex;

            flex-direction: column;

            color: #17365d;

        }


        /* HEADER */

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
                0 3px 10px rgba(0,0,0,0.15);

        }


        .header-logo {

            font-size: 25px;

        }


        .header-title {

            font-size: 20px;

            font-weight: bold;

            letter-spacing: 0.5px;

        }


        /* MAIN */

        .main {

            flex: 1;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 40px 20px;

        }


        /* RESULT CARD */

        .result-card {

            width: 100%;

            max-width: 650px;

            background: white;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px rgba(0,0,0,0.10);

        }


        /* ICON */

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


        .success-icon {

            background: #e8f8f4;

        }


        .error-icon {

            background: #fdecec;

        }


        /* TITLE */

        .result-card h1 {

            font-size: 28px;

            margin-bottom: 15px;

            color: #123b70;

        }


        .result-card p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 20px;

        }


        /* SUCCESS BOX */

        .success-box {

            background: #eefaf6;

            border: 1px solid #c9e9df;

            border-radius: 8px;

            padding: 20px;

            margin: 25px 0;

        }


        .success-box p {

            margin: 5px 0;

            color: #286957;

        }


        .status {

            display: inline-block;

            margin-top: 10px;

            padding: 8px 16px;

            border-radius: 20px;

            background: #fff3cd;

            color: #806400;

            font-size: 13px;

            font-weight: bold;

        }


        /* ERROR BOX */

        .error-box {

            background: #fff1f1;

            border: 1px solid #f1cccc;

            border-radius: 8px;

            padding: 18px;

            margin: 25px 0;

            color: #9b3c3c;

            font-size: 14px;

        }


        /* BUTTONS */

        .button {

            display: inline-block;

            padding: 13px 22px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            margin: 5px;

            transition: 0.25s;

        }


        .primary-button {

            background: #0b3d91;

            color: white;

        }


        .primary-button:hover {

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


        .secondary-button {

            background: white;

            color: #0b3d91;

            border: 1px solid #0b3d91;

        }


        .secondary-button:hover {

            background: #edf4ff;

            transform: translateY(-2px);

        }


        /* FOOTER */

        .footer {

            text-align: center;

            padding: 17px;

            background: white;

            border-top: 1px solid #e0e6ed;

            color: #718096;

            font-size: 13px;

        }


        /* MOBILE */

        @media (max-width: 600px) {

            .header {

                padding: 16px 20px;

            }


            .header-title {

                font-size: 16px;

            }


            .result-card {

                padding: 30px 20px;

            }


            .result-card h1 {

                font-size: 24px;

            }


            .button {

                display: block;

                margin: 10px 0;

            }

        }

    </style>

</head>


<body>


    <!-- HEADER -->

    <header class="header">

        <div class="header-logo">
            🎓
        </div>

        <div class="header-title">
            ONLINE EXAM REGISTRATION SYSTEM
        </div>
        

    </header>



    <!-- MAIN -->

    <main class="main">

        <div class="result-card">


            <?php if ($success) { ?>


                <!-- SUCCESS -->

                <div class="result-icon success-icon">
                    ✓
                </div>

                <h1>
                    Examination Registration Successful!
                </h1>

                <p>
                    Your examination registration has been
                    submitted successfully.
                </p>


                <div class="success-box">

                    <p>
                        <strong>Registration Status</strong>
                    </p>

                    <span class="status">
                        Pending
                    </span>

                </div>


                <a
                    href="add_registration.php"
                    class="button primary-button"
                >
                    📝 Register for Another Examination
                </a>


                <a
                    href="../dashboard.php"
                    class="button secondary-button"
                >
                    ← Back to Dashboard
                </a>


            <?php } else { ?>


                <!-- ERROR -->

                <div class="result-icon error-icon">
                    ✕
                </div>

                <h1>
                    Registration Failed
                </h1>

                <p>
                    We were unable to complete your
                    examination registration.
                </p>


                <div class="error-box">

                    <?php
                    echo htmlspecialchars($error_message);
                    ?>

                </div>


                <a
                    href="add_registration.php"
                    class="button primary-button"
                >
                    Try Again
                </a>


                <a
                    href="../dashboard.php"
                    class="button secondary-button"
                >
                    ← Back to Dashboard
                </a>


            <?php } ?>


        </div>

    </main>



    <!-- FOOTER -->

    <footer class="footer">

        © 2026 Online Exam Registration System.
        All Rights Reserved.

    </footer>


</body>

</html>