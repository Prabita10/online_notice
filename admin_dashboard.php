<?php
session_start();
require "db.php";

/* ---------------------------------
   CHECK ADMIN LOGIN
---------------------------------- */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION["role"] !== "admin" && $_SESSION["role"] !== "administrator") {
    header("Location: login.html");
    exit();
}

$adminName = $_SESSION["name"];


/* ---------------------------------
   DASHBOARD COUNTS
---------------------------------- */

// Total users
$userQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
");

$totalUsers = $userQuery->fetch_assoc()["total"];


// Total notices
$noticeQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM notices
");

$totalNotices = $noticeQuery->fetch_assoc()["total"];


// Total published notices
$publishedQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM notices
    WHERE status = 'published'
");

$totalPublished = $publishedQuery->fetch_assoc()["total"];


// Total categories
$categoryQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM categories
");

$totalCategories = $categoryQuery->fetch_assoc()["total"];


// Recent users
$recentUsers = $conn->query("
    SELECT id, name, email, role
    FROM users
    ORDER BY id DESC
    LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }


        body {

            background-color: #f5f5f5;
            color: #333;

        }


        /* MAIN CONTAINER */

        .dashboard-container {

            width: 1100px;
            min-height: 720px;

            margin: 45px auto;

            border: 1px solid #777;

            background-color: white;

        }


        /* HEADER */

        .top-header {

            height: 70px;

            background-color: #e4e4e4;

            border-bottom: 1px solid #777;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 45px;

        }


        .system-name {

            font-size: 22px;
            font-weight: bold;

        }


        .top-right {

            display: flex;

            align-items: center;

            gap: 35px;

            font-size: 18px;

        }


        .top-right a {

            text-decoration: none;

            color: #333;

        }


        .top-right a:hover {

            text-decoration: underline;

        }


        /* BODY */

        .dashboard-body {

            display: flex;

            min-height: 650px;

        }


        /* SIDEBAR */

        .sidebar {

            width: 250px;

            background-color: #efefef;

            border-right: 1px solid #777;

        }


        .sidebar-top-space {

            height: 20px;

            border-bottom: 1px solid #aaa;

        }


        .menu-item {

            height: 58px;

            display: flex;

            align-items: center;

            padding-left: 22px;

            border-bottom: 1px solid #aaa;

            text-decoration: none;

            color: #333;

            font-size: 18px;

        }


        .menu-item:hover {

            background-color: #dddddd;

        }


        .active {

            background-color: #d4d4d4;

            font-weight: bold;

        }


        .menu-icon {

            width: 35px;

            font-size: 20px;

        }


        /* MAIN CONTENT */

        .main-content {

            width: calc(100% - 250px);

            padding: 30px;

        }


        .dashboard-title {

            font-size: 27px;

            font-weight: bold;

            margin-bottom: 10px;

        }


        .welcome {

            font-size: 16px;

            color: #666;

            margin-bottom: 15px;

        }


        .title-line {

            height: 1px;

            background-color: #555;

            margin-bottom: 25px;

        }


        /* CARDS */

        .cards {

            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 15px;

            margin-bottom: 35px;

        }


        .card {

            border: 1px solid #888;

            background-color: white;

        }


        .card-title {

            height: 50px;

            display: flex;

            justify-content: center;

            align-items: center;

            border-bottom: 1px solid #999;

            font-size: 16px;

            background-color: #eeeeee;

        }


        .card-number {

            height: 80px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 36px;

            font-weight: bold;

        }


        /* SECTION */

        .recent-title {

            font-size: 21px;

            font-weight: 500;

            margin-bottom: 10px;

        }


        .recent-line {

            height: 1px;

            background-color: #555;

            margin-bottom: 10px;

        }


        /* TABLE */

        table {

            width: 100%;

            border-collapse: collapse;

        }


        th {

            background-color: #ededed;

            padding: 12px;

            border-bottom: 1px solid #888;

            text-align: left;

            font-size: 17px;

        }


        td {

            padding: 13px 12px;

            border-bottom: 1px solid #ccc;

            font-size: 15px;

        }


        tr:hover {

            background-color: #fafafa;

        }


        .role {

            text-transform: capitalize;

        }


        .empty {

            text-align: center;

            color: #777;

            padding: 25px;

        }


        /* RESPONSIVE */

        @media(max-width: 1150px) {

            .dashboard-container {

                width: 95%;

            }

        }


        @media(max-width: 850px) {

            .cards {

                grid-template-columns: repeat(2, 1fr);

            }

        }


    </style>

</head>


<body>


<div class="dashboard-container">


    <!-- HEADER -->

    <div class="top-header">


        <div class="system-name">

            Online Notice Board

        </div>


        <div class="top-right">

            <span>

                <?php
                echo htmlspecialchars($adminName);
                ?>

            </span>


            <a href="logout.php">

                Logout

            </a>

        </div>

    </div>



    <div class="dashboard-body">


        <!-- SIDEBAR -->

        <div class="sidebar">


            <div class="sidebar-top-space"></div>


            <a href="admin_dashboard.php"
               class="menu-item active">

                <span class="menu-icon">▣</span>

                Dashboard

            </a>


            <a href="manage_users.php"
               class="menu-item">

                <span class="menu-icon">♙</span>

                Users

            </a>


            <a href="manage_notices.php"
               class="menu-item">

                <span class="menu-icon">▰</span>

                Notices

            </a>


            <a href="manage_categories.php"
               class="menu-item">

                <span class="menu-icon">▢</span>

                Categories

            </a>


            <a href="manage_audiences.php"
               class="menu-item">

                <span class="menu-icon">♧</span>

                Audiences

            </a>


            <a href="acknowledgements.php"
               class="menu-item">

                <span class="menu-icon">✓</span>

                Acknowledgements

            </a>


            <a href="reports.php"
               class="menu-item">

                <span class="menu-icon">▥</span>

                Reports

            </a>


            <a href="logout.php"
               class="menu-item">

                <span class="menu-icon">↗</span>

                Logout

            </a>


        </div>



        <!-- MAIN CONTENT -->

        <div class="main-content">


            <div class="dashboard-title">

                ADMIN DASHBOARD

            </div>


            <div class="welcome">

                Welcome,
                <?php
                echo htmlspecialchars($adminName);
                ?>

            </div>


            <div class="title-line"></div>



            <!-- DASHBOARD CARDS -->

            <div class="cards">


                <div class="card">

                    <div class="card-title">

                        Total Users

                    </div>

                    <div class="card-number">

                        <?php echo $totalUsers; ?>

                    </div>

                </div>



                <div class="card">

                    <div class="card-title">

                        Total Notices

                    </div>

                    <div class="card-number">

                        <?php echo $totalNotices; ?>

                    </div>

                </div>



                <div class="card">

                    <div class="card-title">

                        Published Notices

                    </div>

                    <div class="card-number">

                        <?php echo $totalPublished; ?>

                    </div>

                </div>



                <div class="card">

                    <div class="card-title">

                        Categories

                    </div>

                    <div class="card-number">

                        <?php echo $totalCategories; ?>

                    </div>

                </div>


            </div>



            <!-- RECENT USERS -->

            <div class="recent-title">

                Recent Users

            </div>


            <div class="recent-line"></div>


            <table>


                <thead>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Role</th>

                </tr>

                </thead>



                <tbody>


                <?php
                if ($recentUsers->num_rows > 0):
                ?>


                    <?php
                    while ($user = $recentUsers->fetch_assoc()):
                    ?>


                        <tr>

                            <td>

                                <?php
                                echo $user["id"];
                                ?>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $user["name"]
                                );
                                ?>

                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $user["email"]
                                );
                                ?>

                            </td>


                            <td class="role">

                                <?php
                                echo htmlspecialchars(
                                    $user["role"]
                                );
                                ?>

                            </td>

                        </tr>


                    <?php
                    endwhile;
                    ?>


                <?php
                else:
                ?>


                    <tr>

                        <td colspan="4"
                            class="empty">

                            No users registered.

                        </td>

                    </tr>


                <?php
                endif;
                ?>


                </tbody>


            </table>


        </div>


    </div>


</div>


</body>

</html>