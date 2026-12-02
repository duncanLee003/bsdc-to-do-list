<?php 
session_start();

if (!isset($_SESSION['user_ID'])) {
    header("Location: /bsdc-to-do-list/auth/login.php");
    exit();
}


// set current page
$currentPage = $currentPage ?? 'home'; 

// set header info
$pageTitle = "Home";
$pageDesc = "Welcome";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BSDC To-Do List</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/bsdc-to-do-list/assets/css/style.css">
    

</head>

<body>
    <?php include 'other/sidebar.php'; ?>

    <main class = "main-content">
  

        <?php include 'other/header.php'; ?>

        <section class = "home-welcome">
            <h2> Keep track of your workload </h2>
            <p> Add tasks </p>

                
        </section>

        <!-- note: add the widget stuff here -->

    </main>

    <script src = "assets/js/script.js"></script>




</body>
</html>