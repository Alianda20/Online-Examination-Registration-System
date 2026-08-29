<?php

session_start();

// ======================================================
// 1. CHECK LOGIN
// ======================================================

if (!isset($_SESSION['user'])) {

    header("Location: ../login.php");

    exit();

}

include("../db.php");


// ======================================================
// 2. SEARCH
// ======================================================

$search = trim($_GET['search'] ?? '');


// ======================================================
// 3. PAGINATION
// ======================================================

$limit = 5;

$page = isset($_GET['page'])
    ? (int) $_GET['page']
    : 1;

if ($page < 1) {

    $page = 1;

}

$start = ($page - 1) * $limit;


// ======================================================
// 4. COUNT TOTAL STUDENTS
// ======================================================

$count_stmt = $conn->prepare(

    "SELECT COUNT(*) AS total
     FROM students
     WHERE full_name LIKE ?
     OR course LIKE ?"

);

$search_term = "%" . $search . "%";

$count_stmt->bind_param(

    "ss",

    $search_term,

    $search_term

);

$count_stmt->execute();

$count_result = $count_stmt->get_result();

$total_records = $count_result->fetch_assoc()['total'];

$count_stmt->close();


// ======================================================
// 5. CALCULATE TOTAL PAGES
// ======================================================

$total_pages = ceil($total_records / $limit);


// ======================================================
// 6. GET STUDENTS
// ======================================================

$stmt = $conn->prepare(

    "SELECT id, reg_no, full_name, course,
            gender, phone, email, photo
     FROM students
     WHERE full_name LIKE ?
     OR course LIKE ?
     ORDER BY id DESC
     LIMIT ?, ?"

);

$stmt->bind_param(

    "ssii",

    $search_term,

    $search_term,

    $start,

    $limit

);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student List - Online Exam Registration System</title>
    <link rel="icon"
          type="image/jpg"
          href="../favicon.jpg">

    <link rel="stylesheet" href="../style.css">


    <style>

        /* ======================================================
           STUDENT LIST PAGE
        ====================================================== */

        .page-container {

            width: 100%;

            max-width: 1400px;

            margin: 0 auto;

            padding: 40px 30px;

        }


        /* ======================================================
           PAGE HEADER
        ====================================================== */

        .page-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 30px;

        }


        .page-header h1 {

            margin: 0 0 8px;

            color: #123b70;

            font-size: 30px;

        }


        .page-header p {

            margin: 0;

            color: #65788e;

            font-size: 15px;

        }


        /* ======================================================
           PRIMARY BUTTON
        ====================================================== */

        .primary-button {

            display: inline-block;

            padding: 12px 20px;

            background: #0b3d91;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-size: 14px;

            font-weight: bold;

            transition:
                background 0.2s ease,
                transform 0.2s ease;

        }


        .primary-button:hover {

            background: #082b66;

            transform: translateY(-2px);

        }


        /* ======================================================
           SEARCH CARD
        ====================================================== */

        .search-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 10px;

            padding: 22px;

            margin-bottom: 25px;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, 0.06);

        }


        .search-form {

            display: flex;

            align-items: flex-end;

            gap: 12px;

            flex-wrap: wrap;

        }


        .search-input-wrapper {

            flex: 1;

            min-width: 250px;

        }


        .search-input-wrapper label {

            display: block;

            margin-bottom: 7px;

            color: #17365d;

            font-size: 13px;

            font-weight: bold;

        }


        .search-input-wrapper input {

            width: 100%;

            padding: 11px 13px;

            border: 1px solid #ccd7e3;

            border-radius: 6px;

            font-size: 14px;

            outline: none;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease;

        }


        .search-input-wrapper input:focus {

            border-color: #0b3d91;

            box-shadow:
                0 0 0 3px rgba(11, 61, 145, 0.10);

        }


        /* ======================================================
           SEARCH BUTTON
        ====================================================== */

        .search-button {

            padding: 11px 22px;

            border: none;

            border-radius: 6px;

            background: #0b3d91;

            color: white;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

        }


        .search-button:hover {

            background: #082b66;

        }


        /* ======================================================
           CLEAR BUTTON
        ====================================================== */

        .clear-button {

            padding: 10px 18px;

            border: 1px solid #ccd7e3;

            border-radius: 6px;

            color: #52657a;

            background: white;

            text-decoration: none;

            font-size: 14px;

        }


        .clear-button:hover {

            background: #f4f8fc;

            color: #0b3d91;

        }


        /* ======================================================
           TABLE CARD
        ====================================================== */

        .table-card {

            background: white;

            border: 1px solid #dce5ef;

            border-radius: 10px;

            overflow: hidden;

            box-shadow:
                0 6px 25px rgba(0, 0, 0, 0.07);

        }


        /* ======================================================
           TABLE HEADER
        ====================================================== */

        .table-header {

            padding: 22px 25px;

            border-bottom: 1px solid #e2e8f0;

        }


        .table-header h2 {

            margin: 0 0 5px;

            color: #123b70;

            font-size: 20px;

        }


        .table-header p {

            margin: 0;

            color: #718096;

            font-size: 13px;

        }


        /* ======================================================
           TABLE WRAPPER
        ====================================================== */

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

        }


        /* ======================================================
           DATA TABLE
        ====================================================== */

        .data-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1050px;

        }


        .data-table th {

            padding: 14px 16px;

            background: #f4f8fc;

            color: #17365d;

            border-bottom: 1px solid #dce5ef;

            text-align: left;

            font-size: 13px;

            font-weight: bold;

            white-space: nowrap;

        }


        .data-table td {

            padding: 14px 16px;

            border-bottom: 1px solid #edf1f5;

            color: #52657a;

            font-size: 13px;

            vertical-align: middle;

        }


        .data-table tbody tr {

            transition: background 0.2s ease;

        }


        .data-table tbody tr:hover {

            background: #f8fbff;

        }


        .data-table tbody tr:last-child td {

            border-bottom: none;

        }


        /* ======================================================
           STUDENT PHOTO
        ====================================================== */

        .student-photo {

            width: 55px;

            height: 55px;

            object-fit: cover;

            border-radius: 8px;

            border: 1px solid #dce5ef;

        }


        .no-photo {

            width: 55px;

            height: 55px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #f1f5f9;

            color: #94a3b8;

            border-radius: 8px;

            font-size: 20px;

        }


        /* ======================================================
           REGISTRATION NUMBER
        ====================================================== */

        .reg-number {

            display: inline-block;

            padding: 5px 9px;

            background: #e8f1ff;

            color: #0b3d91;

            border-radius: 5px;

            font-size: 12px;

            font-weight: bold;

        }


        /* ======================================================
           ACTIONS
        ====================================================== */

        .table-actions {

            display: flex;

            gap: 7px;

        }


        .edit-button,
        .delete-button {

            display: inline-block;

            padding: 7px 11px;

            border-radius: 5px;

            text-decoration: none;

            font-size: 12px;

            font-weight: bold;

        }


        .edit-button {

            background: #e8f1ff;

            color: #0b3d91;

        }


        .edit-button:hover {

            background: #d7e7ff;

        }


        .delete-button {

            background: #fde8ea;

            color: #c62828;

        }


        .delete-button:hover {

            background: #fbd5d9;

        }


        /* ======================================================
           EMPTY STATE
        ====================================================== */

        .empty-state {

            text-align: center !important;

            padding: 45px !important;

            color: #718096 !important;

            font-size: 14px !important;

        }


        /* ======================================================
           PAGINATION
        ====================================================== */

        .pagination {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 7px;

            margin-top: 25px;

            flex-wrap: wrap;

        }


        .page-link {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 38px;

            height: 38px;

            padding: 0 12px;

            border: 1px solid #dce5ef;

            border-radius: 6px;

            background: white;

            color: #17365d;

            text-decoration: none;

            font-size: 13px;

            font-weight: bold;

        }


        .page-link:hover {

            border-color: #0b3d91;

            color: #0b3d91;

            background: #f4f8fc;

        }


        .page-link.active {

            background: #0b3d91;

            border-color: #0b3d91;

            color: white;

        }


        /* ======================================================
           BACK LINK
        ====================================================== */

        .back-container {

            margin-top: 25px;

        }


        .back-link {

            color: #0b3d91;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

        }


        .back-link:hover {

            text-decoration: underline;

        }


        /* ======================================================
           MOBILE
        ====================================================== */

        @media (max-width: 700px) {

            .page-container {

                padding: 25px 15px;

            }


            .page-header {

                flex-direction: column;

                align-items: flex-start;

            }


            .page-header h1 {

                font-size: 25px;

            }


            .primary-button {

                width: 100%;

                text-align: center;

            }


            .search-form {

                flex-direction: column;

                align-items: stretch;

            }


            .search-input-wrapper {

                min-width: 100%;

            }


            .search-button,
            .clear-button {

                width: 100%;

                text-align: center;

            }


            .table-header {

                padding: 18px;

            }

        }

    </style>

</head>


<body>


<?php include("../menu.php"); ?>


<div class="page-container">


    <!-- ======================================================
         PAGE HEADER
    ====================================================== -->

    <div class="page-header">

        <div>

            <h1>
                Student List
            </h1>

            <p>
                Manage registered students and their
                examination registration information.
            </p>

        </div>


        <?php if ($_SESSION['role'] === 'admin') { ?>

            <a
                href="add_student.php"
                class="primary-button"
            >

                ➕ Register New Student

            </a>

        <?php } ?>

    </div>


    <!-- ======================================================
         SEARCH
    ====================================================== -->

    <div class="search-card">

        <form
            method="GET"
            action="view_students.php"
            class="search-form"
        >


            <div class="search-input-wrapper">

                <label for="search">
                    Search Students
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    placeholder="Search by name or course..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

            </div>


            <button
                type="submit"
                class="search-button"
            >

                Search

            </button>


            <?php if ($search !== '') { ?>

                <a
                    href="view_students.php"
                    class="clear-button"
                >

                    Clear

                </a>

            <?php } ?>


        </form>

    </div>


    <!-- ======================================================
         STUDENT TABLE
    ====================================================== -->

    <div class="table-card">


        <div class="table-header">

            <h2>
                Registered Students
            </h2>

            <p>

                <?php echo $total_records; ?>

                student<?php echo ($total_records == 1) ? '' : 's'; ?>

                found

            </p>

        </div>


        <div class="table-wrapper">


            <table class="data-table">


                <thead>

                    <tr>

                        <th>
                            ID
                        </th>

                        <th>
                            Photo
                        </th>

                        <th>
                            Registration Number
                        </th>

                        <th>
                            Full Name
                        </th>

                        <th>
                            Course
                        </th>

                        <th>
                            Gender
                        </th>

                        <th>
                            Phone
                        </th>

                        <th>
                            Email
                        </th>

                        <?php if ($_SESSION['role'] === 'admin') { ?>

                            <th>
                                Actions
                            </th>

                        <?php } ?>

                    </tr>

                </thead>


                <tbody>


                <?php

                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {

                ?>


                    <tr>


                        <!-- ID -->

                        <td>

                            <?php
                            echo htmlspecialchars($row['id']);
                            ?>

                        </td>


                        <!-- PHOTO -->

                        <td>

                            <?php if (!empty($row['photo'])) { ?>

                                <img
                                    src="../uploads/<?php
                                        echo htmlspecialchars($row['photo']);
                                    ?>"
                                    width="55"
                                    height="55"
                                    alt="Student Photo"
                                    class="student-photo"
                                >

                            <?php } else { ?>

                                <div class="no-photo">

                                    —

                                </div>

                            <?php } ?>

                        </td>


                        <!-- REGISTRATION NUMBER -->

                        <td>

                            <span class="reg-number">

                                <?php
                                echo htmlspecialchars($row['reg_no']);
                                ?>

                            </span>

                        </td>


                        <!-- FULL NAME -->

                        <td>

                            <strong>

                                <?php
                                echo htmlspecialchars($row['full_name']);
                                ?>

                            </strong>

                        </td>


                        <!-- COURSE -->

                        <td>

                            <?php
                            echo htmlspecialchars($row['course']);
                            ?>

                        </td>


                        <!-- GENDER -->

                        <td>

                            <?php
                            echo htmlspecialchars($row['gender']);
                            ?>

                        </td>


                        <!-- PHONE -->

                        <td>

                            <?php
                            echo htmlspecialchars($row['phone']);
                            ?>

                        </td>


                        <!-- EMAIL -->

                        <td>

                            <?php
                            echo htmlspecialchars($row['email']);
                            ?>

                        </td>


                        <!-- ADMIN ACTIONS -->

                        <?php if ($_SESSION['role'] === 'admin') { ?>

                            <td>

                                <div class="table-actions">


                                    <a
                                        href="edit_student.php?id=<?php
                                            echo urlencode($row['id']);
                                        ?>"
                                        class="edit-button"
                                    >

                                        Edit

                                    </a>


                                    <a
                                        href="delete_student.php?id=<?php
                                            echo urlencode($row['id']);
                                        ?>"
                                        class="delete-button"
                                        onclick="return confirm(
                                            'Are you sure you want to delete this student?'
                                        );"
                                    >

                                        Delete

                                    </a>


                                </div>

                            </td>

                        <?php } ?>


                    </tr>


                <?php

                    }

                } else {

                ?>


                    <tr>

                        <td
                            colspan="<?php
                                echo ($_SESSION['role'] === 'admin')
                                    ? '9'
                                    : '8';
                            ?>"
                            class="empty-state"
                        >

                            No students found.

                        </td>

                    </tr>


                <?php } ?>


                </tbody>


            </table>


        </div>

    </div>


    <!-- ======================================================
         PAGINATION
    ====================================================== -->

    <?php if ($total_pages > 1) { ?>


        <div class="pagination">


            <!-- PREVIOUS -->

            <?php if ($page > 1) { ?>

                <a
                    href="?search=<?php
                        echo urlencode($search);
                    ?>&page=<?php
                        echo $page - 1;
                    ?>"
                    class="page-link"
                >

                    ← Previous

                </a>

            <?php } ?>


            <!-- PAGE NUMBERS -->

            <?php

            for ($i = 1; $i <= $total_pages; $i++) {

            ?>

                <a
                    href="?search=<?php
                        echo urlencode($search);
                    ?>&page=<?php
                        echo $i;
                    ?>"
                    class="page-link
                    <?php echo ($i == $page) ? 'active' : ''; ?>"
                >

                    <?php echo $i; ?>

                </a>

            <?php } ?>


            <!-- NEXT -->

            <?php if ($page < $total_pages) { ?>

                <a
                    href="?search=<?php
                        echo urlencode($search);
                    ?>&page=<?php
                        echo $page + 1;
                    ?>"
                    class="page-link"
                >

                    Next →

                </a>

            <?php } ?>


        </div>


    <?php } ?>


    <!-- ======================================================
         BACK TO DASHBOARD
    ====================================================== -->

    <div class="back-container">

        <a
            href="../dashboard.php"
            class="back-link"
        >

            ← Back to Dashboard

        </a>

    </div>


</div>


</body>

</html>


<?php

$stmt->close();

$conn->close();

?>