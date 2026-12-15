<?php
session_start();

require_once '../database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password_Hash'])){
            session_regenerate_id(true);
            $_SESSION['user_ID'] = $user['user_ID'];
            $_SESSION['first_Name'] = $user['first_Name'];
            $_SESSION['last_Name'] = $user['last_Name'];
            $_SESSION['email'] = $user['email'];
            header("Location: /bsdc-to-do-list/index.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - BSDC To-Do List</title>


        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="/bsdc-to-do-list/assets/css/style.css">
        


    </head>

    <body>
        <main class = "login-content">
 

            <section class = "login-welcome">
                <div class = "college-logo">
                    <img src = "/bsdc-to-do-list/assets/img/bsdc-logo.png" alt = "BSDC Logo">
                </div>
                
                
                <h1>Login</h1>
                
                <?php if (!empty($error)) : ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <?php if (!empty($success)) : ?>
                    <p><?php echo htmlspecialchars($success); ?></p>
                <?php endif; ?>
            
                <section class = "login-desc">
                    <p>Loren ipsumlorem ipsum dolor sit amet consectetur adipiscing elit culpa adipiscing velit officia cumque quod in non pariatur.</p>
                </section>
                
            
                <div class = "login-input">

                
                    <form action = "" method = "POST">  
                        <label for = "email">Email Address</label>
                        <input type = "email" id = "email" name = "email" required>
                    
                        <label for = "password">Password</label>
                        <input type = "password" id = "password" name = "password" required>
                            
                        <p>Forgot password?</p>

                        <div class = "login-button">
                            <button type = "submit">Login</button>
                        </div>
                        

                    </form>
                </div>
                
                <p>Don't have an account? <a href = "register.php">Register here</a>.</p>

            </section>
            <section class = "login-banner">
                
                <!-- <p>test<p> -->
            </section>
        </main>
    </body>
</html>