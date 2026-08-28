<?php

// Make sure the session is available
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<style>

    /* =========================
       NAVIGATION
    ========================= */

    .navigation {
        width: 100%;

        background: linear-gradient(
            135deg,
            #0b3d91,
            #082b66
        );

        padding: 15px 25px;

        display: flex;

        align-items: center;

        justify-content: center;

        flex-wrap: wrap;

        gap: 8px;

        box-shadow:
            0 3px 10px rgba(0, 0, 0, 0.12);

        border-radius: 0 0 8px 8px;
    }


    /* =========================
       NAVIGATION LINKS
    ========================= */

    .navigation a {
        display: inline-block;

        padding: 9px 15px;

        color: white;

        text-decoration: none;

        font-size: 14px;

        font-weight: 600;

        border-radius: 6px;

        transition:
            background 0.2s ease,
            transform 0.2s ease;
    }


    .navigation a:hover {
        background: rgba(255, 255, 255, 0.16);

        transform: translateY(-1px);
    }


    /* =========================
       ACTIVE-STYLE BUTTON
    ========================= */

    .navigation a:first-child {
        background: rgba(255, 255, 255, 0.12);
    }


    /* =========================
       SEPARATOR
    ========================= */

    .navigation .separator {
        color: rgba(255, 255, 255, 0.45);

        font-size: 14px;

        user-select: none;
    }


    /* =========================
       LOGOUT
    ========================= */

    .navigation .logout-link {
        background: rgba(220, 53, 69, 0.9);
    }


    .navigation .logout-link:hover {
        background: #dc3545;
    }


    /* =========================
       NAVIGATION LINE
    ========================= */

    .navigation-line {
        display: none;
    }


    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 700px) {

        .navigation {
            padding: 12px 10px;

            gap: 5px;
        }

        .navigation a {
            padding: 8px 10px;

            font-size: 13px;
        }

        .navigation .separator {
            display: none;
        }

    }


    @media (max-width: 450px) {

        .navigation {
            flex-direction: column;

            align-items: stretch;
        }

        .navigation a {
            width: 100%;

            text-align: center;
        }

    }

</style>


<nav class="navigation">

    <a href="../index.php">
        🏠 Home
    </a>


    <?php if (isset($_SESSION['user'])) { ?>


        <span class="separator">|</span>


        <a href="../dashboard.php">
            📊 Dashboard
        </a>


        <span class="separator">|</span>


        <a href="../exams/view_exams.php">
            📝 Examinations
        </a>


        <?php if ($_SESSION['role'] === 'admin') { ?>


            <span class="separator">|</span>


            <a href="../students/view_students.php">
                👨‍🎓 Students
            </a>


            <span class="separator">|</span>


            <a href="../courses/view_courses.php">
                📚 Courses
            </a>


            <span class="separator">|</span>


            <a href="../admin/registrations/view_registrations.php">
                📋 Registrations
            </a>


            <span class="separator">|</span>


            <a href="../admin/reports/reports.php">
                📊 Reports
            </a>


        <?php } ?>


        <span class="separator">|</span>


        <a
            href="../logout.php"
            class="logout-link"
        >
            🚪 Logout
        </a>


    <?php } else { ?>


        <span class="separator">|</span>


        <a href="../login.php">
            🔐 Login
        </a>


        <span class="separator">|</span>


        <a href="../register.php">
            👤 Register
        </a>


    <?php } ?>

</nav>