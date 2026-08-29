<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account - Online Exam Registration System</title>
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
            background: linear-gradient(135deg, #0b3d91, #082b66);
            color: white;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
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

        .card {
            width: 950px;
            max-width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            border: 1px solid #dce5ef;
        }

        /* =========================
           LEFT SECTION
        ========================= */

        .left-section {
            width: 45%;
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
            height: 175px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 28px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.15);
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
            padding: 40px 50px;
        }

        .register-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #e8f1ff;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 12px;
            font-size: 25px;
        }

        .register-title {
            text-align: center;
            font-size: 27px;
            color: #123b70;
            margin-bottom: 7px;
        }

        .register-description {
            text-align: center;
            color: #65788e;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
            color: #314b68;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5df;
            border-radius: 6px;
            font-size: 14px;
            background: white;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #0b3d91;
            box-shadow: 0 0 0 3px rgba(11, 61, 145, 0.10);
        }

        /* =========================
           REGISTER BUTTON
        ========================= */

        .register-submit {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 6px;
            background: #0b3d91;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 3px;
        }

        .register-submit:hover {
            background: #082f72;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(11, 61, 145, 0.25);
        }

        /* =========================
           DIVIDER
        ========================= */

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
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
            transition: 0.25s;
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
         MAIN CONTENT
    ========================== -->

    <main class="main">

        <div class="card">


            <!-- =========================
                 LEFT SIDE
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

                    Create your account and gain access to
                    examination registration, schedules and
                    other examination services.

                </p>

            </section>


            <!-- =========================
                 RIGHT SIDE
            ========================== -->

            <section class="right-section">

                <div class="register-icon">
                    👤
                </div>

                <h2 class="register-title">
                    Create Account
                </h2>

                <p class="register-description">
                    Create an account to access the examination portal.
                </p>


                <!-- =========================
                     REGISTRATION FORM
                ========================== -->

                <form
                    action="save_user.php"
                    method="POST"
                >


                    <!-- Full Name -->

                    <div class="form-group">

                        <label for="full_name">
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>


                    <!-- Email -->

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


                    <!-- Password -->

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


                    <!-- Confirm Password -->

                    <div class="form-group">

                        <label for="confirm_password">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Confirm your password"
                            required
                        >

                    </div>


                    <!-- Role -->

                    <div class="form-group">

                        <label for="role">
                            Select Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            required
                        >

                            <option value="">
                                -- Select Role --
                            </option>

                            <option value="student">
                                Student
                            </option>

                            <option value="admin">
                                Administrator
                            </option>

                        </select>

                    </div>


                    <!-- Register -->

                    <button
                        type="submit"
                        class="register-submit"
                    >
                        👤 Create Account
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
                    🔐 Already have an account? Login
                </a>


                <!-- Back -->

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