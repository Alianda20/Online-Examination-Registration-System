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
// 2. ONLY ADMIN CAN EDIT STUDENTS
// ======================================================

if ($_SESSION['role'] !== 'admin') {

    die(
        "Access Denied. Only administrators can edit students."
    );

}


include("../db.php");


// ======================================================
// 3. GET STUDENT ID
// ======================================================

$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;


if ($id <= 0) {

    die("Invalid student ID.");

}


// ======================================================
// 4. GET STUDENT
// ======================================================

$stmt = $conn->prepare(
    "SELECT
        id,
        reg_no,
        full_name,
        course,
        gender,
        phone,
        email,
        photo
     FROM students
     WHERE id = ?"
);


$stmt->bind_param(
    "i",
    $id
);


$stmt->execute();


$result = $stmt->get_result();


if ($result->num_rows === 0) {

    $stmt->close();

    $conn->close();

    die("Student not found.");

}


$row = $result->fetch_assoc();


$stmt->close();


// ======================================================
// 5. GET COURSES DYNAMICALLY
// ======================================================

$course_sql = "
    SELECT
        id,
        course_code,
        course_name
    FROM courses
    ORDER BY course_name ASC
";


$course_result = mysqli_query(
    $conn,
    $course_sql
);


if (!$course_result) {

    $conn->close();

    die(
        "Error loading courses: "
        . mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Edit Student - Online Exam Registration System
    </title>
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <link
        rel="stylesheet"
        href="../style.css"
    >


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


        .photo-section {

            display: flex;

            align-items: center;

            gap: 20px;

            padding: 18px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            border-radius: 8px;
        }


        .student-photo {

            width: 120px;

            height: 120px;

            object-fit: cover;

            border-radius: 8px;

            border: 1px solid #cbd5e1;

            background: #ffffff;
        }


        .no-photo {

            width: 120px;

            height: 120px;

            display: flex;

            align-items: center;

            justify-content: center;

            text-align: center;

            border-radius: 8px;

            border: 1px dashed #cbd5e1;

            background: #ffffff;

            color: #718096;

            font-size: 13px;
        }


        .photo-info {

            color: #65788e;

            font-size: 13px;

            line-height: 1.5;
        }


        .photo-info strong {

            display: block;

            color: #17365d;

            margin-bottom: 5px;
        }


        .form-actions {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-top: 30px;

            padding-top: 25px;

            border-top: 1px solid #e2e8f0;
        }


        .update-button {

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


        .update-button:hover {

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
            }


            .form-group.full-width {

                grid-column: auto;
            }


            .photo-section {

                flex-direction: column;

                align-items: flex-start;
            }


            .form-actions {

                flex-direction: column;

                align-items: stretch;
            }


            .update-button,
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
                Edit Student Details
            </h1>

            <p>
                Update the student's registration and
                personal information.
            </p>

        </div>


        <form
            action="update_student.php"
            method="POST"
        >


            <input
                type="hidden"
                name="id"
                value="<?php
                    echo htmlspecialchars($row['id']);
                ?>"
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
                        value="<?php
                            echo htmlspecialchars(
                                $row['reg_no']
                            );
                        ?>"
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
                        value="<?php
                            echo htmlspecialchars(
                                $row['full_name']
                            );
                        ?>"
                        required
                    >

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

                        if (
                            mysqli_num_rows(
                                $course_result
                            ) > 0
                        ) {

                            while (
                                $course =
                                mysqli_fetch_assoc(
                                    $course_result
                                )
                            ) {

                                $selected = (
                                    $row['course']
                                    ===
                                    $course['course_name']
                                )
                                    ? 'selected'
                                    : '';

                        ?>

                            <option
                                value="<?php
                                    echo htmlspecialchars(
                                        $course['course_name']
                                    );
                                ?>"
                                <?php echo $selected; ?>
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

                            <option
                                value=""
                                disabled
                            >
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

                        <option
                            value="Male"
                            <?php
                            if (
                                $row['gender']
                                === 'Male'
                            ) {
                                echo 'selected';
                            }
                            ?>
                        >
                            Male
                        </option>


                        <option
                            value="Female"
                            <?php
                            if (
                                $row['gender']
                                === 'Female'
                            ) {
                                echo 'selected';
                            }
                            ?>
                        >
                            Female
                        </option>

                    </select>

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
                        value="<?php
                            echo htmlspecialchars(
                                $row['phone']
                            );
                        ?>"
                        maxlength="10"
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
                        value="<?php
                            echo htmlspecialchars(
                                $row['email']
                            );
                        ?>"
                        required
                    >

                </div>


                <!-- Current Photo -->

                <div class="form-group full-width">

                    <label>
                        Current Student Photograph
                    </label>


                    <div class="photo-section">


                        <?php

                        if (!empty($row['photo'])) {

                        ?>

                            <img
                                src="../uploads/<?php
                                    echo htmlspecialchars(
                                        $row['photo']
                                    );
                                ?>"
                                class="student-photo"
                                alt="Student Photo"
                            >


                            <div class="photo-info">

                                <strong>
                                    Current Photograph
                                </strong>

                                The student's current
                                photograph is displayed here.

                            </div>


                        <?php

                        } else {

                        ?>

                            <div class="no-photo">

                                No Photo

                            </div>


                            <div class="photo-info">

                                <strong>
                                    No Photograph Uploaded
                                </strong>

                                This student does not
                                currently have a photograph.

                            </div>

                        <?php

                        }

                        ?>

                    </div>

                </div>


            </div>


            <div class="form-actions">


                <button
                    type="submit"
                    class="update-button"
                >
                    Update Student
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

$conn->close();

?>

