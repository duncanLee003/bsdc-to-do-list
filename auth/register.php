<?php 
session_start(); 
require_once '../database.php'; //adds database file to this
$error = '';        
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_Name = trim($_POST['first_Name']);   //trim removes spaces 
    $last_Name = trim($_POST['last_Name']);
    $email = trim($_POST['email']); 
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8){
        $error = "Password must be at least 8 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $sql = "SELECT user_ID FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);    //HASHES PASSWORD FOR SECURITY
            $sql = "INSERT INTO users (first_Name, last_Name, email, password_Hash) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$first_Name, $last_Name, $email, $password_hash]);
            $success = "Registration successful.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BSDC To-Do List</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teachers:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/bsdc-to-do-list/assets/css/style.css">
    


</head>

<body>
    <main class = "register-content">
        
        <section class = "register-welcome">
            <div class = "college-logo">
                <img src = "/bsdc-to-do-list/assets/img/bsdc-logo.png" alt = "BSDC Logo">
            </div>
        
            <h1>Create an Account</h1>

            <?php if (!empty($error)) : ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <?php if (!empty($success)) : ?>
                <p><?php echo htmlspecialchars($success); ?><a href="login.php">Login here</a>.</p>
            <?php endif; ?>

            <section class = "register-desc">
                <p>Loren ipsumlorem ipsum dolor sit amet consectetur adipiscing elit culpa adipiscing velit officia cumque quod in non pariatur.</p>
            </section>

            <div class = "register-input">

                

                <form action ="" method = "POST">
                    <label for = "first_Name">First Name</label>
                    <input type = "text" id = "first_Name" name = "first_Name" required>

                    <label for = "last_Name">Last Name</label>
                    <input type = "text" id = "last_Name" name = "last_Name" required>

                    <label for = "email">Email Address</label>
                    <input type = "email" id = "email" name = "email" required>

                    <label for = "password">Password</label>
                    <input type = "password" id = "password" name = "password" required>

                    <label for = "confirm_password">Confirm Password</label>
                    <input type = "password" id = "confirm_password" name = "confirm_password" required>

                    <div class = "register-button">
                        <button type = "submit">Register</button>
                    </div>
                    
                </form>
            </div>
            
            <p>Already have an account? <a href = "login.php">Login here</a>.</p>

        </section>
        <section class = "register-banner"></section>
    </main>
</body>
</html>