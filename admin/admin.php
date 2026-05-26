<?php
include_once("../connection.php");


if (isset($_POST['add_librarian'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $phone    = $_POST['phone'];

    // Password confirm check
    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check duplicate email or username
        $check = $conn->prepare("SELECT * FROM librarian WHERE email = ? OR username = ?");
        $check->bind_param("ss", $email, $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "<script>alert('Email or Username already exists!');</script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO librarian (username, email, password, phone) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $phone);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Librarian added successfully!');
                        window.location.href = 'librarian_list.php'; // redirect to librarian list page
                      </script>";
            } else {
                echo "<script>alert('Error while adding librarian: " . $conn->error . "');</script>";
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
    <title>Add Librarian</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; display:flex; justify-content:center; align-items:center; height:100vh;
        
        }
        .form-container { background:#fff; 
            background: url(../image/27.jpg) no-repeat ;
            padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); width:400px; }
        .form-container h2 { text-align:center; margin-bottom:20px; }
        .form-container label { display:block; margin-top:10px; font-weight:bold; }
        .form-container input { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px; }
        .form-container button { margin-top:15px; width:100%; padding:10px; 
            font-size: 20px;
            background:#00bfff; border:none; color:#fff; font-weight:bold; border-radius:5px; cursor:pointer; }
        .form-container button:hover { background:#008ecc; }
.back-arrow {
    position: fixed;
    margin-bottom: 500px;
    right: 50px;
    width: 45px;
    height: 45px;
    background-color: #4f46e5;
    color: white;
    border-radius: 50%;
    display: flex;              /* flexbox */
    align-items: center;        /* vertical center */
    justify-content: center;    /* horizontal center */
    font-size: 18px;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-arrow:hover {
    background-color: #4338ca;
    transform: scale(1.1);
}



    </style>
</head>
<body>
    <a href="adtable.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
    </a>

    <div class="form-container">
        <h2>Add Librarian</h2>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <button type="submit" name="add_librarian">Add Librarian</button>
        </form>
    </div>
</body>
</html>
