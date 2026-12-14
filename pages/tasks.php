<?php

require_once '../auth/a_check.php';

// sets current page
$currentPage = 'tasks';

// sets header info
$pageTitle = 'My Tasks';
$pageDesc = 'View and manage your tasks';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Tasks - BSDC To-Do List</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/bsdc-to-do-list/assets/css/style.css">
    

</head>

<body>

    <!-- shared sidebar -->
    <?php include '../other/sidebar.php'; ?>

    <!-- main content -->
    <main class="main-content">

        <!-- shared header -->
        <?php include '../other/header.php'; ?>

        <!-- tasks content-->
        <section class="tasks-content">

            <h2>Your Tasks</h2>

            

        </section>

    </main>


    <script src="../assets/js/script.js"></script>

</body>
</html>
