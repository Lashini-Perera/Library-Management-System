<?php
session_start();

include_once("../connection.php");

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== "student") {
    header("Location: login.php"); // redirect if not logged in or not student
    exit();
}

$student_id = $_SESSION['user_id'];

// Fetch student details
$sql = "SELECT * FROM student WHERE st_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Student not found.";
    exit();
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background: url(../image/d1.jp.jpg);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background:white;
    padding: 30px 40px;
    color: white;
    width: 100%;
    box-sizing: border-box;
}

.logo-section {
    display: flex;
    align-items: center;
}

.logo-img {
    width: 70px;
    height: 70px;
    margin-right: 15px;
}

.site-name {
    font-size: 28px;
    font-weight: bold;
    color: #002ab4ff;
}

.nav-links a {
    color: #00268dff;
    text-decoration: none;
    margin-left: 20px;
    font-weight: bold;
    font-size: 30px;
    transition: color 0.3s;
}

.nav-links a:hover {
    color: #006effff;
    cursor: pointer;
}

/* This is the key part to make the icons zoom */
.nav-links a i {
    transition: transform 0.3s ease; 
}

.nav-links a:hover i {
    transform: scale(1.3); 
}
/* New parent container for positioning */
.profile-layout-container {
    position: relative;
    max-width: 600px;
    margin: 120px auto 0; 
    text-align: center;
}

.profile-container {
    background: white;
    padding: 100px 100px 60px; /* Adjust padding to create space at the top for the image */
    border-radius: 20px;
    box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
}

.profile-pic {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid white;
    
    position: absolute;
    top: -60px; /* Changed from -70px to -60px to align it better */
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
}

h2 {
    color: #4A00E0;
    margin-bottom: 10px;
}

p {
    color: #333;
    margin: 5px 0;
    font-size: 16px;
    line-height: 2;
}

.logout-msg {
    margin-top: 20px;
    color: green;
    font-weight: bold;
}
        </style>
</head>
<body>

<div class="header">
    <div class="logo-section">
        <img src="../image/281.png" alt="Logo" class="logo-img">
        <span class="site-name">PGSLMS</span>
    </div>
    <div class="nav-links">
    <a href="../about.php" title="Home"><i class="fas fa-home"></i></a>
    <a href="history.php" title="History"><i class="fas fa-history"></i> </a>
    <a href="updatepro.php" title="Update Profile"><i class="fas fa-user-edit"></i> </a>
    <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i> </a>
</div>
</div>

<div class="profile-layout-container">
    <img src="../image/user.jp.webp" alt="Profile Picture" class="profile-pic">
    <div class="profile-container">
        <h2><?php echo htmlspecialchars($student['name']); ?></h2>
        <p><strong>Library ID:</strong> <?php echo htmlspecialchars($student['st_id']); ?></p>
        <p><strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($student['phnum']); ?></p>
        <?php
        if (isset($_SESSION['logout_message'])) {
            echo "<p class='logout-msg'>" . $_SESSION['logout_message'] . "</p>";
            unset($_SESSION['logout_message']);
        }
        ?>
    </div>
</div>

</body>
</html>
