<?php
// sets current page
$currentPage = 'support';

// sets header info
$pageTitle = 'Support';
$pageDesc = 'Need help? Find information and resources here';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Support - BSDC To-Do List</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/bsdc-to-do-list/assets/css/style.css">
    <link rel="stylesheet" href="/bsdc-to-do-list/assets/css/support.css">
    

</head>

<body>

    <!-- shared sidebar -->
    <?php include '../other/sidebar.php'; ?>

    <!-- main content -->
    <main class="main-content">

        <!-- shared header-->
        <?php include '../other/header.php'; ?>

        <!-- support content -->
        <section class="support-content">

            <div class="support-banner">
                <h2>Support</h2>
            </div>

            <h3 class="faq-title">Frequently asked questions</h3>

            <div class="support-layout">

                <div class="faq-list">

                    <div class="faq-item">
                        <div class="faq-question">
                            How do I assign a task in a list?
                            <span class="faq-icon">+</span>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            How do I change my email and password?
                            <span class="faq-icon">+</span>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            How do I change my email and password?
                            <span class="faq-icon">&times;</span>
                        </div>
                        <div class="faq-answer">
                            <p>Lorem ipsum dolor sit amet consectetur adipiscing elit in aliquip dolor soluta et fugiat fugiat et placeat eos est.</p>
                            <p>Elit in aliquip dolor soluta et fugiat fugiat et placeat eos est.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            How do I change my email and password?
                            <span class="faq-icon">+</span>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            How do I change my email and password?
                            <span class="faq-icon">+</span>
                        </div>
                    </div>

                </div>

                <div class="support-side">

                    <div class="support-image"></div>

                    <div class="support-contact">
                        <h3>Still have questions?</h3>
                        <p>Contact our support team</p>
                        <p><span>&#9743;</span> ### #### ####</p>
                        <p><span>&#9993;</span> #############</p>
                    </div>

                </div>

            </div>

            <form class="feedback-form" action="" method="post">
                <h2>Suggestions and Bug reports</h2>

                <label for="subjectTitle">Subject Title:</label>
                <input type="text" id="subjectTitle" name="subjectTitle">

                <label for="feedbackType">Feedback Type:</label>
                <select id="feedbackType" name="feedbackType">
                    <option value=""></option>
                    <option value="suggestion">Suggestion</option>
                    <option value="bug">Bug report</option>
                </select>

                <label for="comments">Comments:</label>
                <textarea id="comments" name="comments"></textarea>

                <button type="submit">Submit</button>
            </form>

        </section>

    </main>


    <script src="../assets/js/script.js"></script>

</body>
</html>
