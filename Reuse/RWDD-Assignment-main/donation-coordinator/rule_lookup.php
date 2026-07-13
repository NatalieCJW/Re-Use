<?php
session_start();
require_once 'dbconn.php';   // same-folder connection
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['user_id']);  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Confirmation</title>
    <link rel="stylesheet" href="dono_coor.css">
</head>
<body>
<header class="top-bar">
    <a href="dono_coor_homepage.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="../User + login/redirect.php">Home</a>
        <a href="inbox.php">Inbox</a>
        <a href="contactUs.php">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>
<h1 class='welcome-rule'>Rule Lookup</h1>
<hr class = 'line_rl'>
    <div class = 'rule'>
        <p class = 'rule_p'>-Rule 1: Treat all users with respect. Hate speech, harrassment or bullying will result in an account suspension.  </p><br>
        <p class = 'rule_p'>-Rule 2: All information provided must be accurate</p><br>
        <p class = 'rule_p'>-Rule 3: Do not share private contact details (home address and house phone number) on public boards.</p><br>
        <p class = 'rule_p'>-Rule 4: Please donate only items that are clean, safe, reusable, and owned by you legally.</p><br>
        <p class = 'rule_p'>-Rule 5: Users must pick up the claimed item in 5 business days after receiving the Email Confirmation.</p><br>
        <p class = 'rule_p'>-Rule 6: Faking your project in the eco-challenge is strictly prohibited and may result in account suspension.</p><br>
        <p class = 'rule_p'>-Rule 7: Projects for before & after showcasee wall must be relevant to upcycling, recycling, or restoration, off-topic content will be removed. </p><br>
    </div>
<hr class = 'line_rl2'>
</body>


