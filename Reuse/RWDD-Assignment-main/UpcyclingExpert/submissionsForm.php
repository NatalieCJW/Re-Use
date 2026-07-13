<?php
require_once 'dbconn.php';   // same-folder connection
session_start();
$username = $_SESSION['name']  ?? 'Guest';
$isAuth   = isset($_SESSION['id']);  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
    <style>
        /* ===== RESET & BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background-color: #fff;
            border-bottom: 1px solid #ddd;
        }
        .top-bar .logo {
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            color: #333;
        }
        .top-bar a {
            text-decoration: none;
            color: #333;
            margin-left: 20px;
        }

        /* ===== SUBMISSION FORM LAYOUT (WIREFRAME EXACT) ===== */
        .submission-form-container {
            margin: 40px auto;
            padding: 20px;
            width: 90%;
            max-width: 600px;
            text-align: center;
        }

        .form-title {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .image-placeholder {
            width: 100%;
            height: 200px;
            background-color: #d4edda;
            border: 2px solid #999;
            position: relative;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
        }
        .image-placeholder::before {
            content: " ";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            height: 80%;
            border: 2px solid #999;
            transform: rotate(45deg);
        }
        .image-placeholder::after {
            content: " ";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(135deg);
            width: 80%;
            height: 80%;
            border: 2px solid #999;
        }

        .textarea-placeholder {
            width: 100%;
            height: 120px;
            background-color: #d4edda;
            border: 2px solid #999;
            padding: 12px;
            margin-bottom: 20px;
            text-align: left;
            font-size: 1em;
            font-weight: bold;
            color: #155724;
            resize: vertical;
        }

        .submit-btn {
            padding: 12px 32px;
            background-color: #d4edda;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            font-weight: bold;
            color: #155724;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .submit-btn:hover {
            background-color: #c3e6cb;
        }

        /* ===== HIDE AUTH-ONLY BY DEFAULT ===== */
        [data-visible="auth"] {
            display: none;
        }
    </style>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<header class="top-bar">
    <a href="upcycleExpert.php" class="logo">[Re:Use]</a>
    <nav>
        <a href="upcycleExpert.php">Home</a>
        <a href="#">Inbox</a>
        <a href="#">Contact Us</a>
        <?php if ($isAuth): ?>
            <a href="login.php">Logout</a>
        <?php else: ?>
            <a href="login.php" class="signin-btn">Sign in</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== SUBMISSION FORM (WIREFRAME EXACT) ===== -->
<div class="submission-form-container">
    <h1 class="form-title">Submission Form</h1>
    <label for="file-upload" class="file-upload-label">
        <input type="file" id="file-upload" class="file-upload-input" accept="image/*" />
        Submit Screenshot/Image
    </label>
    <textarea class="textarea-placeholder" placeholder="Describe Action.."></textarea>
    <button class="submit-btn">Submit</button>
</div>

<!-- ===== SHOW AUTH-ONLY ELEMENTS IF LOGGED IN ===== -->
<script>
<?php if ($isAuth): ?>
document.querySelectorAll('[data-visible="auth"]').forEach(el => el.style.display = 'flex');
<?php endif; ?>
</script>

</body>
</html>