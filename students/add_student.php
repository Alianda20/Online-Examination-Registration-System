<?php

session_start();

// ======================================================
// 1. CHECK LOGIN
// ======================================================

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}


// ======================================================
// 2. ONLY ADMIN CAN ADD STUDENTS
// ======================================================

if ($_SESSION['role'] !== 'admin') {
    die("Access Denied. Only administrators can add students.");
}


include("../db.php");


// ======================================================
// 3. GET COURSES
// ======================================================

$course_sql = "
    SELECT id, course_code, course_name
    FROM courses
    ORDER BY course_name ASC
";

$course_result = mysqli_query($conn, $course_sql);

if (!$course_result) {
    die("Error loading courses: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Register Student - Online Exam Registration System
    </title>
       <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <link rel="stylesheet" href="../style.css">

    <style>

        .page-wrapper {

            width: 100%;

            display: flex;

            justify-content: center;

            padding: 40px 20px;
        }


        .form-card {

            width: 100%;

            max-width: 850px;

            background: #ffffff;

            border: 1px solid #dce5ef;

            border-radius: 12px;

            padding: 40px;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, 0.08);
        }


        .page-header {

            padding-bottom: 25px;

            margin-bottom: 30px;

            border-bottom: 1px solid #e2e8f0;
        }


        .page-header h1 {

            margin: 0 0 8px;

            font-size: 28px;

            color: #123b70;
        }


        .page-header p {

            margin: 0;

            color: #65788e;

            font-size: 14px;
        }


        .form-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 22px 25px;
        }


        .form-group {

            display: flex;

            flex-direction: column;
        }


        .form-group.full-width {

            grid-column: 1 / -1;
        }


        .form-group label {

            margin-bottom: 8px;

            color: #17365d;

            font-size: 14px;

            font-weight: bold;
        }


        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="file"],
        .form-group select {

            width: 100%;

            padding: 12px 13px;

            border: 1px solid #cbd5e1;

            border-radius: 6px;

            background: #ffffff;

            color: #17365d;

            font-size: 14px;

            font-family: Arial, Helvetica, sans-serif;

            outline: none;

            box-sizing: border-box;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;
        }


        .form-group input:focus,
        .form-group select:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px rgba(11, 61, 145, 0.10);
        }


        .help-text {

            margin-top: 7px;

            color: #718096;

            font-size: 12px;

            line-height: 1.5;
        }


        .form-actions {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #e2e8f0;
        }


        .submit-button {

            border: none;

            background: #0b3d91;

            color: white;

            padding: 12px 22px;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition:
                background 0.2s ease,
                transform 0.2s ease;
        }


        .submit-button:hover {

            background: #082b66;

            transform: translateY(-1px);
        }


        .back-button {

            display: inline-block;

            padding: 11px 20px;

            border: 1px solid #cbd5e1;

            border-radius: 6px;

            background: #ffffff;

            color: #17365d;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                border-color 0.2s ease;
        }


        .back-button:hover {

            background: #f4f8fc;

            border-color: #0b3d91;

            color: #0b3d91;
        }


        @media (max-width: 700px) {

            .page-wrapper {

                padding: 25px 15px;
            }


            .form-card {

                padding: 25px 20px;
            }


            .page-header h1 {

                font-size: 24px;
            }


            .form-grid {

                grid-template-columns: 1fr;

                gap: 20px;
            }


            .form-group.full-width {

                grid-column: auto;
            }


            .form-actions {

                flex-direction: column;

                align-items: stretch;
            }


            .submit-button,
            .back-button {

                width: 100%;

                text-align: center;

                box-sizing: border-box;
            }

        }

    </style>

</head>


<body>


<?php include("../menu.php"); ?>


<div class="page-wrapper">

    <div class="form-card">


        <div class="page-header">

            <h1>
                Student Registration
            </h1>

            <p>
                Register a new student in the Online Exam
                Registration System.
            </p>

        </div>


        <form
            action="save_student.php"
            method="POST"
            enctype="multipart/form-data"
        >


            <div class="form-grid">


                <!-- Registration Number -->

                <div class="form-group">

                    <label for="reg_no">
                        Registration Number
                    </label>

                    <input
                        type="text"
                        id="reg_no"
                        name="reg_no"
                        placeholder="e.g. IBL12307"
                        required
                    >

                </div>


                <!-- Full Name -->

                <div class="form-group">

                    <label for="full_name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        placeholder="Enter student's full name"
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
                        placeholder="student@example.com"
                        required
                    >

                </div>


                <!-- Phone -->

                <div class="form-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        placeholder="e.g. 0712345678"
                        maxlength="10"
                        required
                    >

                    <span class="help-text">
                        Enter exactly 10 digits.
                    </span>

                </div>


                <!-- Course -->

                <div class="form-group">

                    <label for="course">
                        Course
                    </label>

                    <select
                        id="course"
                        name="course"
                        required
                    >

                        <option value="">
                            -- Select Course --
                        </option>

                        <?php

                        if (mysqli_num_rows($course_result) > 0) {

                            while ($course = mysqli_fetch_assoc($course_result)) {

                        ?>

                            <option
                                value="<?php
                                    echo htmlspecialchars(
                                        $course['course_name']
                                    );
                                ?>"
                            >

                                <?php

                                echo htmlspecialchars(
                                    $course['course_code']
                                )
                                . " - "
                                . htmlspecialchars(
                                    $course['course_name']
                                );

                                ?>

                            </option>

                        <?php

                            }

                        } else {

                        ?>

                            <option value="" disabled>
                                No courses available
                            </option>

                        <?php

                        }

                        ?>

                    </select>

                </div>


                <!-- Gender -->

                <div class="form-group">

                    <label for="gender">
                        Gender
                    </label>

                    <select
                        id="gender"
                        name="gender"
                        required
                    >

                        <option value="">
                            -- Select Gender --
                        </option>

                        <option value="Male">
                            Male
                        </option>

                        <option value="Female">
                            Female
                        </option>

                    </select>

                </div>


                <!-- Photograph -->

                <div class="form-group full-width">

                    <label for="photo">
                        Student Photograph
                    </label>

                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept=".jpg,.jpeg,.png"
                        required
                    >

                    <span class="help-text">
                        Allowed formats: JPG, JPEG and PNG.
                        Maximum size: 2 MB.
                    </span>

                </div>


            </div>


            <div class="form-actions">

                <button
                    type="submit"
                    class="submit-button"
                >
                    Register Student
                </button>

                <a
                    href="view_students.php"
                    class="back-button"
                >
                    ← Back to Students
                </a>

            </div>


        </form>


    </div>

</div>


</body>

</html>

<?php

mysqli_close($conn);

?>
