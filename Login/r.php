<?php
include_once("../connection.php");

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $index_num = $_POST['index_num'];
    $class = $_POST['class'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $phone = $_POST['phone'];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT * FROM student WHERE email = ? OR index_num = ?");
        $check->bind_param("si", $email, $index_num);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "<script>alert('Email or Index Number already exists');</script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO student (name, index_num, class, email, password, phnum) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissss", $name, $index_num, $class, $email, $hashed_password, $phone);
            if ($stmt->execute()) {
    echo "<script>
            alert('Registration successful!');
            window.location.href = '../index.php';
          </script>";
} else {
    echo "Error: " . $conn->error;
}

        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
    background: url('../image/w1.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    flex-direction: column; /* stack header + form */
    align-items: center;
    padding-top: 80px; /* space between header and form */
    padding-bottom: 40px; /* little space at bottom */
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
            color: #fff;
        }

        .form-container {
            background-color: rgba(90, 90, 90, 0.6);
            padding: 40px 30px;
            border-radius: 10px;
            width: 450px;
            color: white;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
           
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            border-bottom: 2px solid #00bfff;
            padding-bottom: 10px;
            color: #fff;
        }

        .form-container label {
            margin: 10px 0 5px;
            display: block;
            font-size: 14px;
        }

        .form-container input, .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: none;
            border-radius: 5px;
            outline: none;
        }

        .form-buttons input[type="reset"],
        .form-buttons button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            height: 45px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .reset-btn {
            background: #46dd0aff;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }

        .reset-btn:hover {
            background-color: #d32f2f;
            color: white;
        }

        .submit-btn {
            background: #00b7ffff;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }

        .submit-btn:hover {
            background-color: #3dd40fff;
        }

        .form-container a {
            color: #030805ff;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
        }

        .form-container .bottom-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            font-weight: bold;
        }

        .top-login-link {
            position: absolute;
            top: 50px;
            right: 50px;
            font-weight: bold;
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.4s ease, transform 0.3s ease, text-decoration 0.3s ease;
            text-decoration: none;
        }

        .top-login-link:hover {
            color: #fff;
            transform: scale(1.1);
            text-decoration: underline;
        }

        .top-login-link a {
            color: white;
            font-size: 1.3rem;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
    <script>
        function validateForm() {
            const password = document.forms["regForm"]["password"].value;
            const confirm = document.forms["regForm"]["confirm_password"].value;
            const phone = document.forms["regForm"]["phone"].value;
            const index_num = document.forms["regForm"]["index_num"].value;

            if (password.length < 6) {
                alert("Password must be at least 6 characters.");
                return false;
            }
            if (password !== confirm) {
                alert("Passwords do not match.");
                return false;
            }
            if (!/^\d{10}$/.test(phone)) {
                alert("Enter a valid 10-digit phone number.");
                return false;
            }
            if (!/^\d+$/.test(index_num)) {
                alert("Index number must contain only numbers.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
  <section id="header">
          <a href="home.php"> <img src="../image/281.png" class="logo" alt="" width="135px"></a>
          <i class="name">PGS</br>LMS</i>
  </section>
<div class="top-login-link">
    <a href="../index.php">Back</a>
</div>

<div class="form-container">
    <h2>Student Registration</h2>
    <form name="regForm" action="" method="POST" onsubmit="return validateForm();">
        <label><i class="fas fa-user"></i> Full Name</label>
        <input type="text" name="name" placeholder="Enter Full Name" required>

        <label><i class="fas fa-id-card"></i> Index Number</label>
        <input type="text" name="index_num" placeholder="Enter Index Number" required>

        <label><i class="fas fa-graduation-cap"></i> Class</label>
        <input type="text" name="class" placeholder="Enter Class" required>


        <label><i class="fas fa-envelope"></i> Email</label>
        <input type="email" name="email" placeholder="Enter Email" required>

        <label><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>

        <label><i class="fas fa-lock"></i> Re-Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <label><i class="fas fa-phone"></i> Phone Number</label>
        <input type="text" name="phone" placeholder="10-digit phone number" required>

        <div class="form-buttons">
            <input type="reset" name="reset" value="Reset" class="reset-btn">
            <button type="submit" name="register" class="submit-btn">Sign Up</button>
        </div>
    </form>

    <div class="bottom-link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>
</body>
</html>