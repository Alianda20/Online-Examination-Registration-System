<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Forgot Password - Online Exam Registration System</title>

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

            flex-direction: column;

            color: #17365d;
        }


        /* =========================
           HEADER
        ========================= */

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


        /* =========================
           MAIN
        ========================= */

        .main {

            flex: 1;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 45px 20px;
        }


        /* =========================
           CARD
        ========================= */

        .card {

            width: 950px;

            max-width: 100%;

            background: white;

            border-radius: 12px;

            overflow: hidden;

            display: flex;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.12);

            border: 1px solid #dce5ef;
        }


        /* =========================
           LEFT SECTION
        ========================= */

        .left-section {

            width: 45%;

            background:
                linear-gradient(
                    135deg,
                    #eaf3ff,
                    #dcecff
                );

            padding: 45px;

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

            text-align: center;
        }


        .exam-image {

            width: 230px;

            height: 175px;

            object-fit: cover;

            border-radius: 10px;

            margin-bottom: 28px;

            box-shadow:
                0 5px 18px rgba(0, 0, 0, 0.15);
        }


        .system-name {

            font-size: 28px;

            font-weight: 700;

            line-height: 1.25;

            color: #0b3570;

            margin-bottom: 15px;
        }


        .tagline {

            font-size: 14px;

            line-height: 1.6;

            color: #506985;

            max-width: 330px;
        }


        /* =========================
           RIGHT SECTION
        ========================= */

        .right-section {

            width: 55%;

            padding: 50px;
        }


        .password-icon {

            width: 60px;

            height: 60px;

            border-radius: 50%;

            background: #e8f1ff;

            display: flex;

            justify-content: center;

            align-items: center;

            margin: 0 auto 15px;

            font-size: 28px;
        }


        .page-title {

            text-align: center;

            font-size: 28px;

            color: #123b70;

            margin-bottom: 8px;
        }


        .page-description {

            text-align: center;

            color: #65788e;

            font-size: 14px;

            line-height: 1.5;

            margin-bottom: 28px;
        }


        /* =========================
           FORM
        ========================= */

        .form-group {

            margin-bottom: 18px;
        }


        .form-group label {

            display: block;

            margin-bottom: 7px;

            font-size: 14px;

            font-weight: 600;

            color: #314b68;
        }


        .form-group input {

            width: 100%;

            padding: 13px 14px;

            border: 1px solid #cbd5df;

            border-radius: 6px;

            font-size: 14px;

            background: white;

            color: #17365d;

            outline: none;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;
        }


        .form-group input:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px
                rgba(11, 61, 145, 0.10);
        }


        /* =========================
           RESET BUTTON
        ========================= */

        .reset-button {

            width: 100%;

            padding: 13px;

            border: none;

            border-radius: 6px;

            background: #0b3d91;

            color: white;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;

            transition:
                background 0.25s ease,
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        .reset-button:hover {

            background: #082f72;

            transform: translateY(-2px);

            box-shadow:
                0 5px 12px
                rgba(11, 61, 145, 0.25);
        }


        /* =========================
           DIVIDER
        ========================= */

        .divider {

            display: flex;

            align-items: center;

            gap: 12px;

            margin: 22px 0;

            color: #8997a8;

            font-size: 13px;
        }


        .divider::before,
        .divider::after {

            content: "";

            flex: 1;

            height: 1px;

            background: #dce2e8;
        }


        /* =========================
           LOGIN BUTTON
        ========================= */

        .login-button {

            display: block;

            width: 100%;

            padding: 12px;

            border: 1px solid #0b3d91;

            border-radius: 6px;

            color: #0b3d91;

            background: white;

            text-align: center;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.25s ease,
                transform 0.25s ease;
        }


        .login-button:hover {

            background: #edf4ff;

            transform: translateY(-2px);
        }


        /* =========================
           BACK HOME
        ========================= */

        .back-home {

            display: block;

            text-align: center;

            margin-top: 15px;

            color: #65788e;

            font-size: 13px;

            text-decoration: none;
        }


        .back-home:hover {

            color: #0b3d91;
        }


        /* =========================
           FOOTER
        ========================= */

        .footer {

            text-align: center;

            padding: 17px;

            background: white;

            border-top: 1px solid #e0e6ed;

            color: #718096;

            font-size: 13px;
        }


        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 750px) {

            .card {

                flex-direction: column;
            }


            .left-section,
            .right-section {

                width: 100%;
            }


            .left-section {

                padding: 35px 25px;
            }


            .right-section {

                padding: 35px 25px;
            }


            .system-name {

                font-size: 25px;
            }


            .header {

                padding: 16px 20px;
            }


            .header-title {

                font-size: 16px;
            }

        }

    </style>

</head>


<body>


    <!-- =========================
         HEADER
    ========================== -->

    <header class="header">

        <div class="header-logo">
            🎓
        </div>

        <div class="header-title">
            ONLINE EXAM REGISTRATION SYSTEM
        </div>

    </header>


    <!-- =========================
         MAIN
    ========================== -->

    <main class="main">

        <div class="card">


            <!-- =========================
                 LEFT SECTION
            ========================== -->

            <section class="left-section">

                <img
                    src="uploads/exam-materials.jpg"
                    alt="Examination materials"
                    class="exam-image"
                >


                <div class="system-name">

                    ONLINE EXAM<br>
                    REGISTRATION SYSTEM

                </div>


                <p class="tagline">

                    Reset your account password and
                    regain access to examination
                    registration and other examination
                    services.

                </p>

            </section>


            <!-- =========================
                 RIGHT SECTION
            ========================== -->

            <section class="right-section">


                <div class="password-icon">

                    🔐

                </div>


                <h2 class="page-title">

                    Forgot Password

                </h2>


                <p class="page-description">

                    Enter your registered email address
                    and choose a new password.

                </p>


                <!-- =========================
                     RESET FORM
                ========================== -->

                <form
                    action="reset_password.php"
                    method="POST"
                >


                    <!-- Email -->

                    <div class="form-group">

                        <label for="email">

                            Email Address

                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your registered email"
                            required
                        >

                    </div>


                    <!-- New Password -->

                    <div class="form-group">

                        <label for="password">

                            New Password

                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your new password"
                            minlength="6"
                            required
                        >

                    </div>


                    <!-- Confirm Password -->

                    <div class="form-group">

                        <label for="confirm_password">

                            Confirm New Password

                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Confirm your new password"
                            minlength="6"
                            required
                        >

                    </div>


                    <!-- Reset -->

                    <button
                        type="submit"
                        class="reset-button"
                    >

                        🔐 Reset Password

                    </button>


                </form>


                <!-- Divider -->

                <div class="divider">

                    OR

                </div>


                <!-- Login -->

                <a
                    href="login.php"
                    class="login-button"
                >

                    🔑 Back to Login

                </a>


                <!-- Home -->

                <a
                    href="index.php"
                    class="back-home"
                >

                    ← Back to Home

                </a>


            </section>

        </div>

    </main>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="footer">

        © 2026 Online Exam Registration System.
        All Rights Reserved.

    </footer>


</body>

</html>

