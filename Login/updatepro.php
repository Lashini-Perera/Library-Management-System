<?php
session_start();
include_once("../connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$st_id = $_SESSION['user_id'];

$name = $index_num = $class = $email = $phnum = "";
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] != "POST" || isset($_POST['load_data'])) {
    $stmt = $conn->prepare("SELECT name, index_num, class, email, phnum FROM student WHERE st_id = ?");
    $stmt->bind_param("i", $st_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $student = $result->fetch_assoc();
        $name = $student['name'];
        $index_num = $student['index_num'];
        $class = $student['class'];
        $email = $student['email'];
        $phnum = $student['phnum'];
    } else {
        die("Student not found.");
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['load_data'])) {
    $name = trim($_POST['name']);
    $index_num = trim($_POST['index_num']);
    $class = trim($_POST['class']);
    $email = trim($_POST['email']);
    $phnum = trim($_POST['phnum']);

    $query = "UPDATE student SET name=?, index_num=?, class=?, email=?, phnum=? WHERE st_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $name, $index_num, $class, $email, $phnum, $st_id);

    if ($stmt->execute()) {
        $message = "✅ Profile updated successfully! <br> Redirecting to profile...";
        $message_type = "success";
        header("Refresh:3; url=profile.php");
    } else {
        $message = "❌ Error updating profile.";
        $message_type = "error";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Profile</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #f0f4f8, #d9e2ec);
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 30px 40px;
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .header img {
        height: 60px;
    }

    .back-link {
        font-size: 16px;
        text-decoration: none;
        color: #007bff;
        background-color: #eaf1ff;
        padding: 8px 16px;
        border-radius: 10px;
        transition: background-color 0.3s ease;
    }

    .back-link i {
        margin-right: 6px;
    }

    .back-link:hover {
        background-color: #cfe0ff;
    }

    .container {
        max-width: 500px;
        margin: 50px auto;
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        color: #1e3a8a;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #333;
    }

    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    button {
        margin-top: 25px;
        padding: 12px;
        width: 100%;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background: #0056b3;
    }

    .message {
        margin-top: 20px;
        padding: 12px;
        text-align: center;
        border-radius: 8px;
        font-weight: bold;
    }

    .message.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
</head>
<body>

<div class="header">
    <img src="../image/281.png" alt="Logo">
    <a class="back-link" href="profile.php"><i class="fas fa-arrow-left"></i> No need Update</a>
</div>

<div class="container">
    <h2><i class="fas fa-user-edit"></i> Update Profile</h2>

    <?php if ($message): ?>
        <div class="message <?= $message_type ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>

        <label for="index_num">Index Number:</label>
        <input type="text" id="index_num" name="index_num" value="<?= htmlspecialchars($index_num) ?>" required>

        <label for="class">Class:</label>
        <input type="text" id="class" name="class" value="<?= htmlspecialchars($class) ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

        <label for="phnum">Phone Number:</label>
        <input type="text" id="phnum" name="phnum" value="<?= htmlspecialchars($phnum) ?>" required>

        <button type="submit"><i class="fas fa-save"></i> Save Changes</button>
    </form>
</div>

</body>
</html>
