<?php
session_start();
include_once("../connection.php");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Student login
    $stmt = $conn->prepare("SELECT st_id, name, password FROM student WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($st_id, $name, $hashed_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_type'] = "student";
            $_SESSION['user_id'] = $st_id;
            $_SESSION['user_name'] = $name;
            echo "<script>
                    alert('Login successful! Welcome, $name.');
                    window.location.href = '../about.php';
                  </script>";
            exit();
        }
    }

    // Librarian login
    $stmt = $conn->prepare("SELECT lib_id, username, password FROM librarian WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($lib_id, $username, $hashed_password);

    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_type'] = "librarian";
            $_SESSION['user_id'] = $lib_id;
            $_SESSION['user_name'] = $username;
            echo "<script>
                    alert('Login successful! Welcome, $username.');
                    window.location.href = '../admin/dashboard.php';
                  </script>";
            exit();
        }
    }

    echo "<script>alert('Invalid email or password');</script>";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #3f0d99, #764ba2);
            background-image: url('../image/home1.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #333;
        }

        #header {
            position: absolute;
            top: 20px;
            left: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 1000;
        }

        #header .logo {
            height: auto;
            width: 80px;
        }

        #header .name {
            font-style: normal;
            font-weight: bold;
            font-size: 22px;
            line-height: 1.2;
            color: #002a9eff;
        }

        .form-box {
            background: rgba(195, 199, 219, 0.1);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.53);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            width: 100%;
            max-width: 400px;
            text-align: center;
            color: white;
        }

        .form-box h2 {
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 28px;
            color: navy;
        }

        .input-group {
            position: relative;
            margin-bottom: 25px;
            color: #000;
        }

        .input-group input {
    width: 100%;
    padding: 14px 45px 14px 15px;
    border: 2px solid transparent;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.2);
    color: black;
    font-size: 16px;
    outline: none;
    transition: all 0.3s ease;
    box-shadow: 0 0 0px rgba(0, 34, 185, 0);
}

        .input-group i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: black;
        }

        button {
            width: 100%;
            background: #0022b9ff;
            color: white;
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #051c83ff;
            
        }

        .top-login-link {
            position: absolute;
            top: 40px;
            right: 40px;
            font-weight: bold;
            font-size: 1.3rem;
            color: #ffffffff;
            text-decoration: none;
           transition: color 0.4s ease, transform 0.3s ease, text-decoration 0.3s ease;

        }

        .top-login-link:hover {
            color: #000;
             transform: scale(1.1);
            text-decoration: underline;
        }

        .input-group input::placeholder {
    color: #000;
    opacity: 1;
}

.input-group input:focus {
    border-color: #0022b9;
    background-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 10px rgba(0, 34, 185, 0.4);
}



        @media (max-width: 450px) {
            .form-box {
                padding: 30px 20px;
            }
        }
    </style>
    <script>
        function validateLogin() {
            let email = document.forms["loginForm"]["email"].value;
            let password = document.forms["loginForm"]["password"].value;
            if (email === "" || password === "") {
                alert("Please enter email and password.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

    <section id="header">
        <a href="home.php"><img src="../image/281.png" class="logo" alt="Logo"></a>
        <i class="name">PGS<br>LMS</i>
    </section>

    <a class="top-login-link" href="../index.php">Back</a>

    <div class="form-box">
        <h2>User Login</h2>
        <form name="loginForm" method="POST" onsubmit="return validateLogin();">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

</body>
</html>
