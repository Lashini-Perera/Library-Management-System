<?php
session_start();
$logout_msg = "";
if (isset($_SESSION['logout_message'])) {
    $logout_msg = $_SESSION['logout_message'];
    unset($_SESSION['logout_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PGS LMS - Welcome</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <style>
@import url('https://fonts.googleapis.com/css2?family=Berkshire+Swash&family=Dancing+Script:wght@400..700&family=Edu+AU+VIC+WA+NT+Hand:wght@400..700&family=Great+Vibes&family=Libertinus+Mono&family=Lobster&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Pacifico&family=Playwrite+BE+VLG:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Sevillana&family=TikTok+Sans:opsz,wght@12..36,300..900&display=swap');
</style>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body, html {
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
    }
    .landing-page {
      background: url('./image/index.jpg') no-repeat center center/cover;
      height: 100vh;
      position: relative;
    }
    .overlay {
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.36);
      z-index: 1;
    }
    .logo {
      position: absolute;
      top: 20px;
      left: 30px;
      width: 130px;
      z-index: 2;
    }
    .top-right-buttons {
  position: absolute;
  top: 50px;
  right: 70px;
  z-index: 2;
}

.top-right-buttons .bttn {
  background-color: #fff;
  color: #000;
  border: 2px solid #fff;
  padding: 7.5px 20px;
  margin-left: 10px;
  border-radius: 50px;
  cursor: pointer;
  font-weight: bold;
  text-decoration: none;
  display: inline-block; /* ensures transform works smoothly */
  transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
}

.top-right-buttons .bttn:hover {
  background-color: #fff; /* still white on hover */
  color: #000;
  transform: scale(1.15); /* slight zoom */
  box-shadow: 0 0 12px #1134fc; 
}



    .content {
      position: absolute;
      z-index: 2;
      top: 50%;
      left: 30%;
      transform: translate(-50%, -50%);
      text-align: left;
      color: white;
    }
    .content h2 {
      font-size: 60px;
      margin-bottom: 10px;
      font-family: "Great Vibes", cursive;
      color: #fff01eff;
      font-weight: bold;

    }
    .content h1 {
  margin-bottom: 30px;
}

.school-name {
  font-size: 50px;
  font-weight: bold;
  color: #000000ff;
  font-family: "Lobster", sans-serif;
  text-shadow: 
    0 0 5px #fff, 
    0 0 10px #ffffffff,
    0 0 20px #5ad0eeff, 
    0 0 30px #7be4f7ff;
}

.system-name {
  font-size: 55px;
  font-weight: bold;
  color: #fff; 
 
    text-shadow: 
     0 0 5px #fff, 
    0 0 10px #385af3ff,
    0 0 20px #113e53ff, 
    0 0 30px #1c282bff;
}

    .btn {
        display: block;
         width: fit-content; 
      background-color: #1d20eeff;
      font-weight: bold;
      font-family: 'Times New Roman', Times, serif;
      color: #ffffffff;
      padding: 8px 30px;
      margin: 20px auto 0;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      right: 90px;
      font-size: 19px;
      text-decoration: none;
      transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
    }
    
  .btn:hover {
      
       background-color: #fff; /* still white on hover */
       color: #000;
       transform: scale(1.15); /* slight zoom */
       box-shadow: 0 0 12px #1134fc; 
    }
    .alert-box {
      position: absolute;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #dff0d8;
      color: #3c763d;
      padding: 12px 25px;
      border-radius: 5px;
      z-index: 3;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<?php if ($logout_msg): ?>
  <div class="alert-box">
    <?php echo $logout_msg; ?>
  </div>
<?php endif; ?>

<div class="landing-page">
  <div class="overlay"></div>

  <img src="image/281.png" alt="PGS LMS Logo" class="logo">

  <div class="top-right-buttons">
    <a href="./Login/r.php" class="bttn">Sign Up</a>
    <a href="./Login/help.php" class="bttn">Contact Us</a>
  </div>

  <div class="content">
  <h2>Welcome to</h2>
  <h1>
    <span class="school-name">Presbyterian Girls’ School</span><br>
    <span class="system-name">Library Management System.</span>
  </h1>
  <a href="./Login/login.php" class="btn">Login</a>
</div>


</body>
</html>
