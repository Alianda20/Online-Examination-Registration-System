<?php

session_start();

include("db.php");


// ======================================================
// 1. RECEIVE FORM DATA
// ======================================================

$email = trim($_POST['email'] ?? '');

$password = $_POST['password'] ?? '';

$confirm_password = $_POST['confirm_password'] ?? '';


// ======================================================
// 2. VALIDATE REQUIRED FIELDS
// ======================================================

if (
    empty($email) ||
    empty($password) ||
    empty($confirm_password)
) {

    die("Please fill in all fields.");

}


// ======================================================
// 3. VALIDATE EMAIL
// ======================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Please enter a valid email address.");

}


// ======================================================
// 4. CHECK PASSWORD MATCH
// ======================================================

if ($password !== $confirm_password) {

    die("Passwords do not match.");

}


// ======================================================
// 5. CHECK PASSWORD LENGTH
// ======================================================

if (strlen($password) < 6) {

    die("Password must be at least 6 characters long.");

}


// ======================================================
// 6. FIND STUDENT ACCOUNT
// ======================================================
//
// Only student accounts can reset their passwords here.
// Administrators should be created using create_admin.php.
//

$stmt = $conn->prepare(
    "SELECT id, full_name, email
     FROM users
     WHERE email = ?
     AND role = 'student'
     LIMIT 1"
);

$stmt->bind_param(
    "s",
    $email
);

$stmt->execute();

$result = $stmt->get_result();


// ======================================================
// 7. CHECK ACCOUNT
// ======================================================

if ($result->num_rows === 0) {

    $stmt->close();

    $conn->close();

    die(
        "No student account was found with that email address."
    );

}


$user = $result->fetch_assoc();

$stmt->close();


// ======================================================
// 8. HASH NEW PASSWORD
// ======================================================

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// ======================================================
// 9. UPDATE PASSWORD
// ======================================================

$stmt = $conn->prepare(
    "UPDATE users
     SET password = ?
     WHERE id = ?
     AND role = 'student'"
);

$stmt->bind_param(
    "si",
    $hashed_password,
    $user['id']
);


// ======================================================
// 10. EXECUTE UPDATE
// ======================================================

if ($stmt->execute()) {


    // ==================================================
    // 11. LOG ACTIVITY
    // ==================================================

    if (isset($_SESSION['user_id'])) {

        $user_id = $_SESSION['user_id'];

    } else {

        $user_id = $user['id'];

    }


    $activity =
        "Password Reset: " .
        $user['email'];

    $date = date("Y-m-d");

    $time = date("H:i:s");


    $log_stmt = $conn->prepare(
        "INSERT INTO logs
        (user_id, activity, date, time)
        VALUES (?, ?, ?, ?)"
    );


    if ($log_stmt) {

        $log_stmt->bind_param(
            "isss",
            $user_id,
            $activity,
            $date,
            $time
        );

        $log_stmt->execute();

        $log_stmt->close();

    }


    // ==================================================
    // 12. SUCCESS PAGE
    // ==================================================

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Password Reset - Online Exam Registration System</title>

    <link rel="icon"
          type="image/jpg"
          href="favicon.jpg">


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

            color: #17365d;
        }


        .success-card {

            width: 100%;

            max-width: 600px;

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);
        }


        .success-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 22px;

            border-radius: 50%;

            background: #e8f8f4;

            color: #198754;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;
        }


        h1 {

            color: #123b70;

            font-size: 27px;

            margin-bottom: 12px;
        }


        .message {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 25px;
        }


        .account {

            background: #f7faff;

            border: 1px solid #e1e8f0;

            border-radius: 8px;

            padding: 16px;

            margin-bottom: 25px;

            color: #53677d;

            font-size: 14px;
        }


        .account strong {

            color: #123b70;
        }


        .login-button {

            display: inline-block;

            padding: 12px 24px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition: 0.2s;
        }


        .login-button:hover {

            background: #082b66;

            transform: translateY(-1px);
        }


        @media (max-width: 600px) {

            .success-card {

                padding: 35px 25px;
            }


            h1 {

                font-size: 24px;
            }

        }

    </style>

</head>


<body>


    <div class="success-card">


        <div class="success-icon">

            ✓

        </div>


        <h1>

            Password Reset Successfully

        </h1>


        <p class="message">

            Your password has been changed successfully.
            You can now use your new password to log
            into the examination system.

        </p>


        <div class="account">

            <strong>
                Account:
            </strong>

            <?php
            echo htmlspecialchars(
                $user['email']
            );
            ?>

        </div>


        <a
            href="login.php"
            class="login-button"
        >

            🔑 Login to Your Account

        </a>


    </div>


</body>

</html>

<?php

} else {


    // ==================================================
    // UPDATE FAILED
    // ==================================================

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Password Reset Failed</title>

    <link rel="icon"
          type="image/jpg"
          href="favicon.jpg">


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;
        }


        .error-card {

            width: 100%;

            max-width: 600px;

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.10);
        }


        .error-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 22px;

            border-radius: 50%;

            background: #fdebec;

            color: #dc3545;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;

            font-weight: bold;
        }


        h1 {

            color: #123b70;

            font-size: 27px;

            margin-bottom: 15px;
        }


        .error-message {

            background: #fff5f5;

            border: 1px solid #f1caca;

            border-radius: 7px;

            padding: 15px;

            color: #842029;

            margin-bottom: 25px;

            font-size: 14px;
        }


        .back-button {

            display: inline-block;

            padding: 12px 24px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;
        }


        .back-button:hover {

            background: #082b66;
        }

    </style>

</head>


<body>


    <div class="error-card">


        <div class="error-icon">

            !

        </div>


        <h1>

            Password Reset Failed

        </h1>


        <div class="error-message">

            <?php

            echo htmlspecialchars(
                $stmt->error
            );

            ?>

        </div>


        <a
            href="forgot_password.php"
            class="back-button"
        >

            ← Try Again

        </a>


    </div>


</body>

</html>

<?php

}


$stmt->close();

$conn->close();

?>
