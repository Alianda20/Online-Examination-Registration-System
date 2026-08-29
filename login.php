<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Online Exam Registration System</title>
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

        /* HEADER */

        .header {
            width: 100%;
            background: linear-gradient(135deg, #0b3d91, #082b66);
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

        /* MAIN */

        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }

        .card {
            width: 900px;
            max-width: 100%;
            min-height: 500px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            border: 1px solid #dce5ef;
        }

        /* LEFT SIDE */

        .left-section {
            width: 50%;
            background: linear-gradient(135deg, #eaf3ff, #dcecff);
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .exam-image {
            width: 230px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.15);
        }

        .system-name {
            font-size: 30px;
            font-weight: 700;
            line-height: 1.25;
            color: #0b3570;
            margin-bottom: 15px;
        }

        .tagline {
            font-size: 15px;
            line-height: 1.6;
            color: #506985;
            max-width: 350px;
        }

        /* RIGHT SIDE */

        .right-section {
            width: 50%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-icon {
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

        .login-title {
            text-align: center;
            font-size: 27px;
            color: #123b70;
            margin-bottom: 8px;
        }

        .login-description {
            text-align: center;
            color: #65788e;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #314b68;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5df;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #0b3d91;
            box-shadow: 0 0 0 3px rgba(11,61,145,0.10);
        }

        /* REMEMBER + FORGOT */

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 25px;
            font-size: 13px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #52677e;
        }

        .remember input {
            width: 15px;
            height: 15px;
        }

        .forgot {
            color: #0b3d91;
            text-decoration: none;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        /* BUTTON */

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            background: #0b3d91;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .login-button:hover {
            background: #082f72;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(11,61,145,0.25);
        }

        /* DIVIDER */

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

        /* REGISTER BUTTON */

        .register-button {
            display: block;
            width: 100%;
            padding: 13px;
            border: 1px solid #0b3d91;
            border-radius: 6px;
            color: #0b3d91;
            background: white;
            text-align: center;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            transition: 0.25s;
        }

        .register-button:hover {
            background: #edf4ff;
            transform: translateY(-2px);
        }

        /* BACK HOME */

        .back-home {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #65788e;
            font-size: 13px;
            text-decoration: none;
        }

        .back-home:hover {
            color: #0b3d91;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            padding: 18px;
            background: white;
            border-top: 1px solid #e0e6ed;
            color: #718096;
            font-size: 13px;
        }

        /* MOBILE */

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
                padding: 40px 25px;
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

        <div class="card">

            <!-- LEFT SECTION -->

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
                    Register for your examinations, view your examination
                    schedule and manage your examination activities online.
                </p>

            </section>


            <!-- RIGHT SECTION -->

            <section class="right-section">

                <div class="login-icon">
                    👤
                </div>

                <h2 class="login-title">
                    Student Login
                </h2>

                <p class="login-description">
                    Sign in to access your examination portal.
                </p>


                <!-- LOGIN FORM -->

                <form action="authenticate.php" method="POST">

                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <div class="form-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                name="remember"
                            >

                            Remember Me

                        </label>

                        <a
                            href="forgot_password.php"
                            class="forgot"
                        >
                            Forgot Password?
                        </a>

                    </div>


                    <button
                        type="submit"
                        class="login-button"
                    >
                        🔐 Login
                    </button>

                </form>


                <div class="divider">
                    OR
                </div>


                <a
                    href="register.php"
                    class="register-button"
                >
                    👤 Create Account
                </a>


                <a
                    href="index.php"
                    class="back-home"
                >
                    ← Back to Home
                </a>

            </section>

        </div>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        © 2026 Online Exam Registration System.
        All Rights Reserved.

    </footer>

</body>

</html>