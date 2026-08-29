```php
<?php

include("db.php");


// ======================================================
// 1. RECEIVE FORM DATA
// ======================================================

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role = $_POST['role'] ?? '';


// ======================================================
// 2. VALIDATE REQUIRED FIELDS
// ======================================================

if (
    empty($full_name) ||
    empty($email) ||
    empty($password) ||
    empty($confirm_password) ||
    empty($role)
) {

    showError("Please fill in all fields.");

}


// ======================================================
// 3. VALIDATE EMAIL
// ======================================================

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    showError("Please enter a valid email address.");

}


// ======================================================
// 4. CHECK PASSWORD MATCH
// ======================================================

if ($password !== $confirm_password) {

    showError("Passwords do not match.");

}


// ======================================================
// 5. CHECK PASSWORD LENGTH
// ======================================================

if (strlen($password) < 6) {

    showError("Password must be at least 6 characters long.");

}


// ======================================================
// 6. VALIDATE ROLE
// ======================================================

if ($role !== "student" && $role !== "admin") {

    showError("Invalid role selected.");

}


// ======================================================
// 7. CHECK DUPLICATE EMAIL
// ======================================================

$stmt = $conn->prepare(
    "SELECT id
     FROM users
     WHERE email = ?"
);

if (!$stmt) {

    showError("Unable to process registration. Please try again.");

}

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $stmt->close();

    showError(
        "Email already exists. Please use another email address."
    );

}

$stmt->close();


// ======================================================
// 8. HASH PASSWORD
// ======================================================

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// ======================================================
// 9. INSERT USER
// ======================================================

$stmt = $conn->prepare(
    "INSERT INTO users
    (full_name, email, password, role)
    VALUES (?, ?, ?, ?)"
);

if (!$stmt) {

    showError("Unable to create your account. Please try again.");

}

$stmt->bind_param(
    "ssss",
    $full_name,
    $email,
    $hashed_password,
    $role
);


// ======================================================
// 10. SAVE USER
// ======================================================

if ($stmt->execute()) {

    $stmt->close();

    $conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registration Successful - Online Exam Registration System</title>

    <link rel="stylesheet"
          href="style.css">

    <style>

        /* =========================================
           PAGE
        ========================================= */

        .message-page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px 20px;

            background: #f4f7fb;
        }


        /* =========================================
           MESSAGE CARD
        ========================================= */

        .message-card {

            width: 100%;

            max-width: 650px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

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

            font-weight: bold;
        }


        /* =========================================
           HEADING
        ========================================= */

        .message-card h1 {

            margin: 0 0 12px;

            color: #123b70;

            font-size: 28px;
        }


        /* =========================================
           DESCRIPTION
        ========================================= */

        .message-card > p {

            color: #65788e;

            font-size: 15px;

            line-height: 1.6;

            margin: 0 0 25px;
        }


        /* =========================================
           ACCOUNT DETAILS
        ========================================= */

        .account-details {

            background: #f7faff;

            border: 1px solid #e1e8f0;

            border-radius: 8px;

            padding: 20px;

            margin-bottom: 25px;

            text-align: left;
        }


        .account-details p {

            margin: 10px 0;

            color: #53677d;

            font-size: 14px;
        }


        .account-details strong {

            color: #123b70;
        }


        /* =========================================
           LOGIN BUTTON
        ========================================= */

        .login-button {

            display: inline-block;

            padding: 12px 25px;

            background: #0b3d91;

            color: #ffffff;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }


        .login-button:hover {

            background: #082b66;

            transform: translateY(-2px);

            box-shadow:
                0 5px 12px rgba(
                    11,
                    61,
                    145,
                    0.20
                );
        }


        /* =========================================
           FOOTER
        ========================================= */

        .message-footer {

            margin-top: 22px;

            color: #8a9aad;

            font-size: 12px;
        }


        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 600px) {

            .message-page {

                padding: 20px 15px;
            }


            .message-card {

                padding: 30px 20px;
            }


            .message-card h1 {

                font-size: 24px;
            }


            .login-button {

                width: 100%;

                box-sizing: border-box;
            }

        }

    </style>

</head>


<body>


<div class="message-page">


    <div class="message-card">


        <!-- Success Icon -->

        <div class="success-icon">

            ✓

        </div>


        <!-- Heading -->

        <h1>

            Registration Successful!

        </h1>


        <!-- Message -->

        <p>

            Your account has been created successfully.
            You can now log in to the Online Exam
            Registration System.

        </p>


        <!-- Account Details -->

        <div class="account-details">

            <p>

                <strong>
                    Name:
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

                <?php
                echo htmlspecialchars(
                    ucfirst($role)
                );
                ?>

            </p>

        </div>


        <!-- Login -->

        <a
            href="login.php"
            class="login-button"
        >

            Login to Your Account

        </a>


        <div class="message-footer">

            Online Exam Registration System

        </div>


    </div>


</div>


</body>

</html>

<?php

} else {

    $error_message = $stmt->error;

    $stmt->close();

    $conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registration Failed - Online Exam Registration System</title>

    <link rel="stylesheet"
          href="style.css">

    <style>

        /* =========================================
           PAGE
        ========================================= */

        .message-page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px 20px;

            background: #f4f7fb;
        }


        /* =========================================
           ERROR CARD
        ========================================= */

        .message-card {

            width: 100%;

            max-width: 650px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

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
           ERROR ICON
        ========================================= */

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


        /* =========================================
           HEADING
        ========================================= */

        .message-card h1 {

            margin: 0 0 12px;

            color: #123b70;

            font-size: 28px;
        }


        /* =========================================
           ERROR MESSAGE
        ========================================= */

        .error-message {

            background: #fff5f5;

            border: 1px solid #f1caca;

            border-radius: 7px;

            padding: 16px;

            color: #842029;

            margin: 20px 0 25px;

            font-size: 14px;

            line-height: 1.5;
        }


        /* =========================================
           BACK BUTTON
        ========================================= */

        .back-button {

            display: inline-block;

            padding: 12px 24px;

            background: #0b3d91;

            color: #ffffff;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }


        .back-button:hover {

            background: #082b66;

            transform: translateY(-2px);
        }


        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 600px) {

            .message-page {

                padding: 20px 15px;
            }


            .message-card {

                padding: 30px 20px;
            }


            .message-card h1 {

                font-size: 24px;
            }


            .back-button {

                width: 100%;

                box-sizing: border-box;
            }

        }

    </style>

</head>


<body>


<div class="message-page">


    <div class="message-card">


        <!-- Error Icon -->

        <div class="error-icon">

            !

        </div>


        <!-- Heading -->

        <h1>

            Registration Failed

        </h1>


        <!-- Error -->

        <div class="error-message">

            <?php

            echo htmlspecialchars(
                $error_message
            );

            ?>

        </div>


        <!-- Back -->

        <a
            href="register.php"
            class="back-button"
        >

            ← Back to Registration

        </a>


    </div>


</div>


</body>

</html>

<?php

}


// ======================================================
// FUNCTION: DISPLAY VALIDATION ERROR
// ======================================================

function showError($message)
{

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registration Error - Online Exam Registration System</title>
       <link rel="icon"
          type="image/jpg"
          href="favicon.jpg">

    <link rel="stylesheet"
          href="style.css">

    <style>

        .message-page {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px 20px;

            background: #f4f7fb;
        }


        .message-card {

            width: 100%;

            max-width: 650px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 45px;

            text-align: center;

            box-shadow:
                0 8px 30px rgba(
                    0,
                    0,
                    0,
                    0.08
                );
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


        .message-card h1 {

            margin: 0 0 12px;

            color: #123b70;

            font-size: 28px;
        }


        .error-message {

            background: #fff5f5;

            border: 1px solid #f1caca;

            border-radius: 7px;

            padding: 16px;

            color: #842029;

            margin: 20px 0 25px;

            font-size: 14px;

            line-height: 1.5;
        }


        .back-button {

            display: inline-block;

            padding: 12px 24px;

            background: #0b3d91;

            color: #ffffff;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }


        .back-button:hover {

            background: #082b66;

            transform: translateY(-2px);
        }


        @media (max-width: 600px) {

            .message-page {

                padding: 20px 15px;
            }


            .message-card {

                padding: 30px 20px;
            }


            .message-card h1 {

                font-size: 24px;
            }


            .back-button {

                width: 100%;

                box-sizing: border-box;
            }

        }

    </style>

</head>


<body>


<div class="message-page">


    <div class="message-card">


        <div class="error-icon">

            !

        </div>


        <h1>

            Registration Error

        </h1>


        <div class="error-message">

            <?php

            echo htmlspecialchars($message);

            ?>

        </div>


        <a
            href="register.php"
            class="back-button"
        >

            ← Back to Registration

        </a>


    </div>


</div>


</body>

</html>

<?php

    $conn->close();

    exit();

}

?>
```
