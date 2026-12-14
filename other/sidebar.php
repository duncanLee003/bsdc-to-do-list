<?php $currentPage = $currentPage ?? 'home'; ?>

<aside class = "sidebar" id = "sidebar">

    <button class = "sidebar-close" id = "sidebarClose" type = "button"> ✕ </button>


    <div class = "sidebar-logo">
        <img src = "/bsdc-to-do-list/assets/img/bsdc-logo.png" alt = "BSDC Logo">
        <p>To-Do List Manager</p>
    </div>

    <nav class = "sidebar-nav">


        <!-- checks if currentPage variable equals page name, if so then it adds active class-->
        <a href = "/bsdc-to-do-list/index.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'home') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Home
        </a>

        <a href = "/bsdc-to-do-list/pages/tasks.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'tasks') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Tasks
        </a>

        <a href = "/bsdc-to-do-list/pages/lists.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'lists') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Lists
        </a>   
        
        <a href = "/bsdc-to-do-list/pages/calendar.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'calendar') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Calendar
        </a>

        <a href = "/bsdc-to-do-list/pages/completed.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'completed') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Completed
        </a>
        
        <a href = "/bsdc-to-do-list/pages/settings.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'settings') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Settings

        </a>

        <a href = "/bsdc-to-do-list/pages/support.php" 
            class = "sidebar-nav-link <?php
        
            if ($currentPage === 'support') {
                echo 'active';
            } else {
                echo '';
            }
        
            ?>">

            <span>O</span> Support
        </a>


        <a href="/bsdc-to-do-list/auth/logout.php">
            Logout
        </a>

    </nav>

 

</aside>

