<?php

session_start();

include("db.php");


// ======================================================
// 1. RECEIVE FORM DATA
// ======================================================

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';


// ======================================================
// 2. VALIDATE REQUIRED FIELDS
// ======================================================

if (
    empty($full_name) ||
    empty($email) ||
    empty($password) ||
    empty($confirm_password)
) {

    die("Please fill in all required fields.");

}


// ======================================================
// 3. VALIDATE EMAIL
// ======================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    die("Please enter a valid email address.");

}


// ======================================================
// 4. CHECK PASSWORDS
// ======================================================

if ($password !== $confirm_password) {

    die("Passwords do not match.");

}


// ======================================================
// 5. VALIDATE PASSWORD LENGTH
// ======================================================

if (strlen($password) < 6) {

    die("Password must be at least 6 characters long.");

}


// ======================================================
// 6. CHECK DUPLICATE EMAIL
// ======================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM users
     WHERE email = ?"
);

$stmt->bind_param(
    "s",
    $email
);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows > 0) {

    $stmt->close();
    $conn->close();

    die("An account with this email address already exists. Please use another email.");

}


$stmt->close();


// ======================================================
// 7. HASH PASSWORD
// ======================================================

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// ======================================================
// 8. AUTOMATICALLY SET ROLE TO STUDENT
// ======================================================

$role = "student";


// ======================================================
// 9. INSERT STUDENT ACCOUNT
// ======================================================

$stmt = $conn->prepare(
    "INSERT INTO users
    (
        full_name,
        email,
        password,
        role
    )
    VALUES (?, ?, ?, ?)"
);


$stmt->bind_param(
    "ssss",
    $full_name,
    $email,
    $hashed_password,
    $role
);


// ======================================================
// 10. SAVE ACCOUNT
// ======================================================

if ($stmt->execute()) {

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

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

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            display: flex;

            flex-direction: column;

            color: #17365d;
        }


        .header {

            background:
                linear-gradient(
                    135deg,
                    #0b3d91,
                    #082b66
                );

            color: white;

            padding: 18px 40px;

            font-size: 20px;

            font-weight: bold;

            box-shadow:
                0 3px 10px
                rgba(0, 0, 0, 0.15);
        }


        .main {

            flex: 1;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 40px 20px;
        }


        .message-card {

            width: 650px;

            max-width: 100%;

            background: white;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px
                rgba(0, 0, 0, 0.10);
        }


        .success-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #e8f8f4;

            color: #198754;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 38px;

            font-weight: bold;
        }


        h1 {

            color: #123b70;

            font-size: 28px;

            margin-bottom: 12px;
        }


        .message {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 25px;
        }


        .account-info {

            background: #f7faff;

            border: 1px solid #e1e8f0;

            border-radius: 8px;

            padding: 18px;

            text-align: left;

            margin-bottom: 25px;
        }


        .account-info p {

            margin: 9px 0;

            font-size: 14px;

            color: #53677d;
        }


        .account-info strong {

            color: #123b70;
        }


        .login-button {

            display: inline-block;

            padding: 12px 25px;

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

            .message-card {

                padding: 30px 20px;
            }


            .header {

                padding: 16px 20px;

                font-size: 16px;
            }

        }

    </style>

</head>


<body>


<header class="header">

    🎓 ONLINE EXAM REGISTRATION SYSTEM

</header>


<main class="main">

    <div class="message-card">


        <div class="success-icon">

            ✓

        </div>


        <h1>

            Registration Successful!

        </h1>


        <p class="message">

            Your student account has been created
            successfully. You can now log in to the
            examination registration system.

        </p>


        <div class="account-info">

            <p>

                <strong>
                    Full Name:
                </strong>

                <?php
                echo htmlspecialchars($full_name);
                ?>

            </p>


            <p>

                <strong>
                    Email:
                </strong>

                <?php
                echo htmlspecialchars($email);
                ?>

            </p>


            <p>

                <strong>
                    Account Type:
                </strong>

                Student

            </p>

        </div>


        <a
            href="login.php"
            class="login-button"
        >

            🔐 Login to Your Account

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

} else {

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registration Failed</title>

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

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f4f8fc;

            min-height: 100vh;

            display: flex;

            flex-direction: column;
        }


        .header {

            background:
                linear-gradient(
                    135deg,
                    #0b3d91,
                    #082b66
                );

            color: white;

            padding: 18px 40px;

            font-size: 20px;

            font-weight: bold;
        }


        .main {

            flex: 1;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 40px 20px;
        }


        .message-card {

            max-width: 600px;

            width: 100%;

            background: white;

            padding: 40px;

            border-radius: 12px;

            text-align: center;

            border: 1px solid #dce5ef;

            box-shadow:
                0 8px 30px
                rgba(0, 0, 0, 0.10);
        }


        .error-icon {

            width: 70px;

            height: 70px;

            margin: 0 auto 20px;

            border-radius: 50%;

            background: #fdebec;

            color: #dc3545;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

            font-weight: bold;
        }


        h1 {

            color: #123b70;

            margin-bottom: 20px;
        }


        .error-message {

            background: #fff5f5;

            border: 1px solid #f1caca;

            color: #842029;

            padding: 15px;

            border-radius: 7px;

            margin-bottom: 25px;

            font-size: 14px;
        }


        .button {

            display: inline-block;

            padding: 12px 22px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-weight: bold;
        }


        .button:hover {

            background: #082b66;
        }


        .footer {

            text-align: center;

            padding: 17px;

            background: white;

            border-top: 1px solid #e0e6ed;

            color: #718096;

            font-size: 13px;
        }

    </style>

</head>


<body>


<header class="header">

    🎓 ONLINE EXAM REGISTRATION SYSTEM

</header>


<main class="main">

    <div class="message-card">


        <div class="error-icon">

            !

        </div>


        <h1>

            Registration Failed

        </h1>


        <div class="error-message">

            <?php

            echo htmlspecialchars(
                $stmt->error
            );

            ?>

        </div>


        <a
            href="register.php"
            class="button"
        >

            ← Back to Registration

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

}


// ======================================================
// 11. CLOSE CONNECTION
// ======================================================

$stmt->close();

$conn->close();

?>