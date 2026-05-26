<?php
session_start();
session_unset();
session_destroy();

// Start new session just to store logout message
session_start();
$_SESSION['logout_message'] = " You have successfully logged out!";

// Redirect to index.php after 3 seconds
header("refresh:3;url=../index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out...</title>
    <style>
        body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e0f7fa, #80deea);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.logout-box {
    background-color: white;
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    text-align: center;
    max-width: 400px;
    width: 100%;
    animation: fadeIn 1s ease;
}

.logout-box h2 {
    color: #ff0037ff;
    font-size: 28px;
    margin-bottom: 10px;
}

.logout-box p {
    color: #555;
    font-size: 16px;
    margin-bottom: 20px;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 5px solid #b2dfdb;
    border-top: 5px solid #000c79ff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

/* Animations */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

    </style>
</head>
<body>
    <div class="logout-box">
        <h2>Logging Out...</h2>
        <p>You’ll be redirected to the login page shortly.</p>
        <div class="spinner"></div>
    </div>
</body>
</html>
