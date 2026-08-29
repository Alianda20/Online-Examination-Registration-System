<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Online Exam Registration System</title>
    <link rel="icon"
          type="image/jpg"
          href="favicon.jpg">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #eef5ff, #ffffff);
            color: #12345b;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px;
        }

        .home-container {
            width: 100%;
            max-width: 900px;

            background: #ffffff;

            border-radius: 20px;

            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.12);

            overflow: hidden;

            text-align: center;
        }

        /* Top header */

        .header {
            background: linear-gradient(135deg, #0b3d91, #155ab6);

            color: white;

            padding: 22px 30px;

            font-size: 22px;
            font-weight: bold;

            letter-spacing: 0.5px;
        }

        /* Main content */

        .content {
            padding: 45px 30px 50px;
        }

        /* Logo */

        .logo {
            width: 130px;
            height: 130px;

            object-fit: cover;

            border-radius: 50%;

            border: 5px solid #e8f1ff;

            box-shadow: 0 8px 25px rgba(11, 61, 145, 0.18);

            margin-bottom: 25px;
        }

        /* Heading */

        h1 {
            font-size: 42px;

            line-height: 1.15;

            color: #0b3d91;

            margin-bottom: 18px;
        }

        .subtitle {
            max-width: 650px;

            margin: 0 auto 12px;

            font-size: 18px;

            line-height: 1.6;

            color: #53657a;
        }

        .description {
            max-width: 620px;

            margin: 0 auto 35px;

            font-size: 15px;

            line-height: 1.6;

            color: #718096;
        }

        /* Buttons */

        .buttons {
            display: flex;

            justify-content: center;

            align-items: center;

            gap: 15px;

            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;

            min-width: 180px;

            padding: 14px 28px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 16px;

            font-weight: bold;

            transition: all 0.25s ease;
        }

        .btn-login {
            background: #0b3d91;

            color: white;

            box-shadow: 0 5px 15px rgba(11, 61, 145, 0.25);
        }

        .btn-login:hover {
            background: #082f70;

            transform: translateY(-2px);

            box-shadow: 0 8px 20px rgba(11, 61, 145, 0.3);
        }

        .btn-register {
            background: white;

            color: #0b3d91;

            border: 2px solid #0b3d91;
        }

        .btn-register:hover {
            background: #0b3d91;

            color: white;

            transform: translateY(-2px);
        }

        .btn-dashboard {
            background: #0b3d91;

            color: white;
        }

        .btn-logout {
            background: #dc3545;

            color: white;
        }

        .btn-logout:hover {
            background: #b52a37;

            transform: translateY(-2px);
        }

        /* Footer */

        .footer {
            border-top: 1px solid #e5eaf0;

            padding: 18px;

            color: #718096;

            font-size: 13px;

            background: #fafcff;
        }

        /* Mobile */

        @media (max-width: 600px) {

            body {
                padding: 15px;
            }

            .content {
                padding: 35px 20px 40px;
            }

            h1 {
                font-size: 30px;
            }

            .subtitle {
                font-size: 16px;
            }

            .logo {
                width: 110px;
                height: 110px;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

        }

    </style>

</head>

<body>

    <div class="home-container">

        <!-- Header -->

        <div class="header">
            🎓 Online Exam Registration System
        </div>


        <!-- Main Content -->

        <div class="content">

            <!-- Logo / Image -->

            <img
                src="uploads/exam-materials.jpg"
                alt="Examination Materials"
                class="logo"
            >


            <h1>
                Online Exam<br>
                Registration System
            </h1>


            <p class="subtitle">
                Welcome to the Online Exam Registration System.
            </p>


            <p class="description">
                Register for your examinations, view your examination
                schedule, manage your registrations and access your
                examination activities online.
            </p>


            <!-- Navigation Buttons -->

            <div class="buttons">

                <?php if (isset($_SESSION['user'])) { ?>

                    <a
                        href="dashboard.php"
                        class="btn btn-dashboard"
                    >
                        📊 Go to Dashboard
                    </a>

                    <a
                        href="logout.php"
                        class="btn btn-logout"
                    >
                        🚪 Logout
                    </a>

                <?php } else { ?>

                    <a
                        href="login.php"
                        class="btn btn-login"
                    >
                        🔐 Login
                    </a>

                    <a
                        href="register.php"
                        class="btn btn-register"
                    >
                        👤 Create Account
                    </a>

                <?php } ?>

            </div>

        </div>


        <!-- Footer -->

        <div class="footer">
            © <?php echo date("Y"); ?> Online Exam Registration System.
            All Rights Reserved.
        </div>

    </div>

</body>

</html>