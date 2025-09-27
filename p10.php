<?php
session_start();

$valid_username = "admin";
$valid_password = "12345";

$timeout = 10;

if (isset($_GET['action']) && $_GET['action'] === "logout") {
    session_unset();
    session_destroy();
    header("Location: p10.php?msg=You have logged out successfully.");
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time();
        header("Location: p10.php");
        exit;
    } else {
        $message = "&#10060; Invalid username or password!";
    }
}

$logged_in = isset($_SESSION['username']);
$remaining = $timeout;

if ($logged_in) {
    $elapsed = time() - $_SESSION['last_activity'];
    if ($elapsed >= $timeout) {
        session_unset();
        session_destroy();
        $logged_in = false;
        $message = "&#9888;&#65039; Session expired. Please login again.";
    } else {
        $remaining = $timeout - $elapsed;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Student Portal Login</title>
        <style>
            * { 
                font-family: cursive; 
            }
            body {
                background: #fff5f5;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .box {
                background: #c62828;
                color: white;
                padding: 25px;
                border-radius: 12px;
                width: 350px;
                box-shadow: 0 0 8px gray;
                text-align: center;
            }
            input {
                width: 90%;
                padding: 8px;
                margin: 10px 0;
                border: none;
                border-radius: 5px;
            }
            button {
                width: 95%;
                padding: 10px;
                background: #19ffff;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-weight: bold;
            }
            a {
                display: inline-block;
                margin-top: 12px;
                padding: 8px 12px;
                background: #ff7043;
                border-radius: 6px;
                color: white;
                text-decoration: none;
            }
            .msg {
                margin-top: 12px;
                background: white;
                color: black;
                padding: 6px;
                border-radius: 6px;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <div class="box">
            <?php if ($logged_in): ?>
            <h2>&#128100; Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>This is your protected student dashboard.</p>
            <p id="countdown">⏳ Session will expire in <?php echo $remaining; ?> seconds</p>
            <a href="p10.php?action=logout">&#128682; Logout</a>
            <script>
                let timeLeft = <?php echo $remaining; ?>;
                const countdownEl = document.getElementById('countdown');

                const timer = setInterval(() => {
                    timeLeft--;
                    countdownEl.innerHTML = "&#x23F3; Session will expire in " + timeLeft + " seconds";
                    if(timeLeft <= 0){
                        clearInterval(timer);
                        window.location.href = "p10.php";
                    }
                }, 1000);
            </script>

            <?php else: ?>
            <h2>&#128274; Student Login</h2>
            <form method="post" action="">
                <input type="text" name="username" placeholder="Enter Username" required><br>
                <input type="password" name="password" placeholder="Enter Password" required><br>
                <button type="submit">Login</button>
            </form>
            <?php
                if (!empty($message)) echo "<p class='msg'>$message</p>";
                if (isset($_GET['msg'])) echo "<p class='msg'>" . htmlspecialchars($_GET['msg']) . "</p>";
            ?>
        <?php endif; ?>
        </div>
    </body>
</html>